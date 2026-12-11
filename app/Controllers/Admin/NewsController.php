<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\NewsModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

class NewsController extends BaseController
{
    public function index()
    {
        $user         = $this->currentUser();
        $statusFilter = $this->request->getGet('status');
        $statusFilter = is_string($statusFilter) && $statusFilter !== '' ? $statusFilter : null;

        $model = model(NewsModel::class);

        return view('admin/news/index', [
            'title'          => 'Manage News',
            'news_list'      => $model->getAdminPaginated($user, $statusFilter, 5),
            'pager'          => $model->pager,
            'current_status' => $statusFilter,
            'user'           => $user,
        ]);
    }

    public function new()
    {
        helper('form');

        return view('admin/news/form', [
            'title'  => 'Create News Item',
            'action' => base_url('admin/news'),
            'news'   => null,
            'user'   => $this->currentUser(),
        ]);
    }

    public function create()
    {
        helper('form');

        $user  = $this->currentUser();
        $rules = $this->validationRules();

        if (! $this->validate($rules)) {
            return view('admin/news/form', [
                'title'  => 'Create News Item',
                'action' => base_url('admin/news'),
                'news'   => null,
                'user'   => $user,
            ]);
        }

        $imagePath = $this->handleImageUpload();
        $model     = model(NewsModel::class);
        $title     = trim((string) $this->request->getPost('title'));
        $body      = trim((string) $this->request->getPost('body'));
        $status    = $this->resolveAllowedStatus((string) $this->request->getPost('status'), $user);
        $now       = date('Y-m-d H:i:s');

        $record = [
            'title'        => $title,
            'slug'         => $model->generateUniqueSlug($title),
            'body'         => $body,
            'image'        => $imagePath,
            'status'       => $status,
            'author_id'    => (int) $user['id'],
            'published_by' => $status === NewsModel::STATUS_PUBLISHED ? (int) $user['id'] : null,
            'published_at' => $status === NewsModel::STATUS_PUBLISHED ? $now : null,
        ];

        $model->insert($record);

        return redirect()->to('/admin/news')->with('success', 'News item created (' . $status . ').');
    }

    public function edit(int $id)
    {
        helper('form');

        $model = model(NewsModel::class);
        $news  = $this->findOrFail($model, $id);
        $user  = $this->currentUser();

        if (! $this->canModify($user, $news)) {
            return $this->forbid('You are not authorized to edit this news item.');
        }

        return view('admin/news/form', [
            'title'  => 'Edit News Item',
            'action' => base_url('admin/news/' . $id . '/update'),
            'news'   => $news,
            'user'   => $user,
        ]);
    }

    public function update(int $id)
    {
        helper('form');

        $model = model(NewsModel::class);
        $news  = $this->findOrFail($model, $id);
        $user  = $this->currentUser();

        if (! $this->canModify($user, $news)) {
            return $this->forbid('You are not authorized to update this news item.');
        }

        if (! $this->validate($this->validationRules())) {
            return view('admin/news/form', [
                'title'  => 'Edit News Item',
                'action' => base_url('admin/news/' . $id . '/update'),
                'news'   => $news,
                'user'   => $user,
            ]);
        }

        $title     = trim((string) $this->request->getPost('title'));
        $body      = trim((string) $this->request->getPost('body'));
        $imagePath = $news['image'];

        if ($this->request->getPost('remove_image') === '1') {
            $this->deleteImageFile($news['image']);
            $imagePath = null;
        }

        $newImagePath = $this->handleImageUpload();
        if ($newImagePath !== null) {
            $this->deleteImageFile($news['image']);
            $imagePath = $newImagePath;
        }

        $updateData = [
            'title' => $title,
            'slug'  => $title !== $news['title'] ? $model->generateUniqueSlug($title, $id) : $news['slug'],
            'body'  => $body,
            'image' => $imagePath,
        ];

        $requestedStatus = (string) $this->request->getPost('status');
        if ($requestedStatus !== '') {
            $resolvedStatus       = $this->resolveAllowedStatus($requestedStatus, $user, $news['status']);
            $updateData['status'] = $resolvedStatus;

            if ($resolvedStatus === NewsModel::STATUS_PUBLISHED && $news['status'] !== NewsModel::STATUS_PUBLISHED) {
                $updateData['published_by'] = (int) $user['id'];
                $updateData['published_at'] = date('Y-m-d H:i:s');
            } elseif ($resolvedStatus !== NewsModel::STATUS_PUBLISHED) {
                $updateData['published_by'] = null;
                $updateData['published_at'] = null;
            }
        }

        $model->update($id, $updateData);

        return redirect()->to('/admin/news')->with('success', 'News item updated.');
    }

    public function delete(int $id)
    {
        $user = $this->currentUser();
        if (! $this->isEditorOrAdmin($user)) {
            return $this->forbid('Only editors and admins can delete news items.');
        }

        $model = model(NewsModel::class);
        $news  = $this->findOrFail($model, $id);

        $this->deleteImageFile($news['image']);
        $model->delete($id);

        return redirect()->to('/admin/news')->with('success', 'News item deleted.');
    }

    public function submit(int $id)
    {
        $model = model(NewsModel::class);
        $news  = $this->findOrFail($model, $id);
        $user  = $this->currentUser();

        if (! $this->canModify($user, $news)) {
            return $this->forbid('You are not authorized to submit this news item.');
        }

        if ($news['status'] !== NewsModel::STATUS_DRAFT) {
            return redirect()->to('/admin/news')->with('error', 'Only draft articles can be submitted for review.');
        }

        $model->update($id, [
            'status' => NewsModel::STATUS_PENDING_REVIEW,
        ]);

        return redirect()->to('/admin/news')->with('success', 'News item submitted for review.');
    }

    public function publish(int $id)
    {
        $user = $this->currentUser();
        if (! $this->isEditorOrAdmin($user)) {
            return $this->forbid('Only editors and admins can publish news items.');
        }

        $model = model(NewsModel::class);
        $this->findOrFail($model, $id);

        $model->update($id, [
            'status'       => NewsModel::STATUS_PUBLISHED,
            'published_by' => (int) $user['id'],
            'published_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/news')->with('success', 'News item published.');
    }

    public function reject(int $id)
    {
        $user = $this->currentUser();
        if (! $this->isEditorOrAdmin($user)) {
            return $this->forbid('Only editors and admins can return news items to draft.');
        }

        $model = model(NewsModel::class);
        $this->findOrFail($model, $id);

        $model->update($id, [
            'status'       => NewsModel::STATUS_DRAFT,
            'published_by' => null,
            'published_at' => null,
        ]);

        return redirect()->to('/admin/news')->with('success', 'News item returned to draft.');
    }

    public function archive(int $id)
    {
        $user = $this->currentUser();
        if (! $this->isEditorOrAdmin($user)) {
            return $this->forbid('Only editors and admins can archive news items.');
        }

        $model = model(NewsModel::class);
        $this->findOrFail($model, $id);

        $model->update($id, [
            'status' => NewsModel::STATUS_ARCHIVED,
        ]);

        return redirect()->to('/admin/news')->with('success', 'News item archived.');
    }

    private function currentUser(): array
    {
        return (array) session()->get('user');
    }

    private function isEditorOrAdmin(array $user): bool
    {
        return in_array($user['role'] ?? '', [UserModel::ROLE_ADMIN, UserModel::ROLE_EDITOR], true);
    }

    private function canModify(array $user, array $news): bool
    {
        if ($this->isEditorOrAdmin($user)) {
            return true;
        }

        if (($user['role'] ?? '') === UserModel::ROLE_AUTHOR) {
            $isOwner  = (int) ($news['author_id'] ?? 0) === (int) ($user['id'] ?? -1);
            $editable = in_array($news['status'], [NewsModel::STATUS_DRAFT, NewsModel::STATUS_PENDING_REVIEW], true);

            return $isOwner && $editable;
        }

        return false;
    }

    private function resolveAllowedStatus(string $requested, array $user, string $fallback = NewsModel::STATUS_DRAFT): string
    {
        if ($this->isEditorOrAdmin($user)) {
            return in_array($requested, NewsModel::STATUSES, true) ? $requested : $fallback;
        }

        // Authors can only keep an article in draft or pending_review.
        $authorAllowed = [NewsModel::STATUS_DRAFT, NewsModel::STATUS_PENDING_REVIEW];
        if (in_array($requested, $authorAllowed, true)) {
            return $requested;
        }

        return in_array($fallback, $authorAllowed, true) ? $fallback : NewsModel::STATUS_DRAFT;
    }

    private function validationRules(): array
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'body'  => 'required|min_length[10]|max_length[10000]',
        ];

        $image = $this->request->getFile('image');
        if ($image instanceof UploadedFile && $image->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';
        }

        return $rules;
    }

    private function handleImageUpload(): ?string
    {
        $file = $this->request->getFile('image');
        if (! ($file instanceof UploadedFile) || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if (! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $uploadDir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'news';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        return 'uploads/news/' . $newName;
    }

    private function deleteImageFile(?string $relativePath): void
    {
        if ($relativePath === null || $relativePath === '') {
            return;
        }

        $normalized = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, ltrim($relativePath, '/\\'));
        $prefix     = 'uploads' . DIRECTORY_SEPARATOR . 'news' . DIRECTORY_SEPARATOR;

        if (! str_starts_with($normalized, $prefix)) {
            return;
        }

        $fullPath = FCPATH . $normalized;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }

    private function findOrFail(NewsModel $model, int $id): array
    {
        $news = $model->find($id);
        if ($news === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $news;
    }

    private function forbid(string $message)
    {
        return $this->response
            ->setStatusCode(403)
            ->setBody(view('errors/custom_403', [
                'title'   => '403 Forbidden',
                'message' => $message,
            ]));
    }
}
