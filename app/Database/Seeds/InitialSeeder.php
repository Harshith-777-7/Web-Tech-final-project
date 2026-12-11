<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $demoUsers = [
            [
                'name'          => 'Admin User',
                'email'         => 'admin@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'admin',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Editor User',
                'email'         => 'editor@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'editor',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Author User',
                'email'         => 'author@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'author',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'name'          => 'Reader User',
                'email'         => 'reader@example.com',
                'password_hash' => password_hash('password123', PASSWORD_DEFAULT),
                'role'          => 'reader',
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        $usersTable = $this->db->table('users');
        foreach ($demoUsers as $user) {
            $exists = $usersTable->where('email', $user['email'])->get()->getRowArray();
            if ($exists === null) {
                $usersTable->insert($user);
            }
        }

        $author = $usersTable->where('email', 'author@example.com')->get()->getRowArray();
        $editor = $usersTable->where('email', 'editor@example.com')->get()->getRowArray();

        $authorId = $author['id'] ?? 1;
        $editorId = $editor['id'] ?? 1;

        $newsTable = $this->db->table('news');

        // Mark existing pre-migration rows as published so they stay visible on the public archive.
        $newsTable
            ->where('author_id', null)
            ->update([
                'status'       => 'published',
                'author_id'    => $authorId,
                'published_by' => $editorId,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);

        $sampleArticles = [
            [
                'title'        => 'Local Science Fair Opens This Weekend',
                'slug'         => 'local-science-fair-opens-this-weekend',
                'body'         => 'Students from across the city will present prototypes and research posters at the annual science fair.',
                'image'        => null,
                'status'       => 'published',
                'author_id'    => $authorId,
                'published_by' => $editorId,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'City Library Extends Evening Hours',
                'slug'         => 'city-library-extends-evening-hours',
                'body'         => 'Starting next Monday, the central public library will remain open until 9 PM on weekdays for readers and students.',
                'image'        => null,
                'status'       => 'published',
                'author_id'    => $authorId,
                'published_by' => $editorId,
                'published_at' => $now,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Campus Tech Club Hosts CodeIgniter Workshop',
                'slug'         => 'campus-tech-club-hosts-codeigniter-workshop',
                'body'         => 'Participants learned MVC patterns, migrations, CSRF protection, and role-based filters in a hands-on session.',
                'image'        => null,
                'status'       => 'pending_review',
                'author_id'    => $authorId,
                'published_by' => null,
                'published_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
            [
                'title'        => 'Upcoming Weather Advisory Draft',
                'slug'         => 'upcoming-weather-advisory-draft',
                'body'         => 'Draft notes covering expected rainfall and commuter guidance for the upcoming week.',
                'image'        => null,
                'status'       => 'draft',
                'author_id'    => $authorId,
                'published_by' => null,
                'published_at' => null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ];

        foreach ($sampleArticles as $article) {
            $exists = $newsTable->where('slug', $article['slug'])->get()->getRowArray();
            if ($exists === null) {
                $newsTable->insert($article);
            }
        }
    }
}
