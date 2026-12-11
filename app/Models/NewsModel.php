<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    public const STATUS_DRAFT          = 'draft';
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_PUBLISHED      = 'published';
    public const STATUS_ARCHIVED       = 'archived';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PENDING_REVIEW,
        self::STATUS_PUBLISHED,
        self::STATUS_ARCHIVED,
    ];

    protected $table         = 'news';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'title',
        'slug',
        'body',
        'image',
        'status',
        'author_id',
        'published_by',
        'published_at',
    ];

    /**
     * Get paginated published news items for the public archive.
     */
    public function getPublishedPaginated(int $perPage = 5): array
    {
        return $this->select('news.*, users.name AS author_name')
            ->join('users', 'users.id = news.author_id', 'left')
            ->where('news.status', self::STATUS_PUBLISHED)
            ->orderBy('news.published_at', 'DESC')
            ->orderBy('news.id', 'DESC')
            ->paginate($perPage);
    }

    /**
     * Get a single published news item by slug.
     */
    public function getPublishedBySlug(string $slug): ?array
    {
        return $this->select('news.*, users.name AS author_name')
            ->join('users', 'users.id = news.author_id', 'left')
            ->where('news.slug', $slug)
            ->where('news.status', self::STATUS_PUBLISHED)
            ->first();
    }

    /**
     * Get paginated news items for the admin dashboard.
     * Authors only see their own articles; editors and admins see all articles.
     */
    public function getAdminPaginated(array $user, ?string $status = null, int $perPage = 5): array
    {
        $builder = $this->select('news.*, authors.name AS author_name, publishers.name AS publisher_name')
            ->join('users AS authors', 'authors.id = news.author_id', 'left')
            ->join('users AS publishers', 'publishers.id = news.published_by', 'left');

        if (($user['role'] ?? '') === UserModel::ROLE_AUTHOR) {
            $builder->where('news.author_id', (int) $user['id']);
        }

        if ($status !== null && in_array($status, self::STATUSES, true)) {
            $builder->where('news.status', $status);
        }

        return $builder->orderBy('news.id', 'DESC')->paginate($perPage);
    }

    /**
     * Generate a unique URL slug from a title.
     */
    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = url_title($title, '-', true);
        if ($base === '') {
            $base = 'news-item';
        }

        $slug    = $base;
        $counter = 2;

        while (true) {
            $query = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $query->where('id !=', $ignoreId);
            }

            if ($query->first() === null) {
                return $slug;
            }

            $slug = $base . '-' . $counter;
            $counter++;
        }
    }
}
