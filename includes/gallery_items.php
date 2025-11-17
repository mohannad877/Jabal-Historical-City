<?php

require_once __DIR__ . '/../config/database.php';

function getGalleryItems(string $category): array
{
    try {
        $conn = getConnection();
        $stmt = $conn->prepare('SELECT id, title, description, image_path, created_at FROM gallery_items WHERE category = :category ORDER BY created_at DESC');
        $stmt->execute(['category' => $category]);
        return $stmt->fetchAll();
    } catch (Throwable $th) {
        error_log('Failed to fetch gallery items: ' . $th->getMessage());
        return [];
    }
}

function getGalleryCounts(): array
{
    try {
        $conn = getConnection();
        $stmt = $conn->query('SELECT category, COUNT(*) as total FROM gallery_items GROUP BY category');
        $rows = $stmt->fetchAll();
        $counts = [];
        foreach ($rows as $row) {
            $counts[$row['category']] = (int) $row['total'];
        }
        return $counts;
    } catch (Throwable $th) {
        error_log('Failed to count gallery items: ' . $th->getMessage());
        return [];
    }
}

function getRecentGalleryItems(int $limit = 5): array
{
    try {
        $conn = getConnection();
        $stmt = $conn->prepare('SELECT id, category, title, description, image_path, created_at FROM gallery_items ORDER BY created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (Throwable $th) {
        error_log('Failed to fetch recent gallery items: ' . $th->getMessage());
        return [];
    }
}

function addGalleryItem(string $category, string $title, string $description, string $imagePath): bool
{
    try {
        $conn = getConnection();
        $stmt = $conn->prepare('INSERT INTO gallery_items (category, title, description, image_path) VALUES (:category, :title, :description, :image_path)');
        return $stmt->execute([
            'category' => $category,
            'title' => $title,
            'description' => $description,
            'image_path' => $imagePath,
        ]);
    } catch (Throwable $th) {
        error_log('Failed to add gallery item: ' . $th->getMessage());
        return false;
    }
}


