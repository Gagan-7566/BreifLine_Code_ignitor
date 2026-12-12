<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * News model for BriefLine articles.
 */
class NewsModel extends Model
{
    public const CATEGORIES = [
        'Science',
        'Space',
        'Clean Energy',
        'Technology',
        'Environment',
    ];

    public const STATUSES = [
        'draft',
        'published',
    ];

    protected $table            = 'news';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'description',
        'content',
        'category',
        'image',
        'status',
    ];

    protected $useTimestamps = false;

    /**
     * Fetch published articles ordered from newest to oldest.
     *
     * @return list<array<string, mixed>>
     */
    public function getPublished(): array
    {
        return $this->where('status', 'published')
            ->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Fetch all articles for the admin management table.
     *
     * @return list<array<string, mixed>>
     */
    public function getAllOrdered(): array
    {
        return $this->orderBy('created_at', 'DESC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    /**
     * Resolve a stored image field into a public-relative path.
     */
    public static function resolveImagePath(?string $image): ?string
    {
        $image = trim((string) $image);
        if ($image === '') {
            return null;
        }

        if (strpos($image, 'images/') === 0 || strpos($image, 'uploads/') === 0) {
            return $image;
        }

        return 'uploads/' . basename($image);
    }
}
