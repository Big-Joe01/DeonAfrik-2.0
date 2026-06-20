<?php
/**
 * Property Management – MySQL backend
 */

require_once __DIR__ . '/../classes/Database.php';

class Property
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->ensureDefaultsExist();
    }

    // ── Public API ───────────────────────────────────────────

    public function getAll(): array
    {
        $rows = $this->db->query(
            'SELECT * FROM properties ORDER BY created_at DESC'
        )->fetchAll();
        return array_map([$this, 'decode'], $rows);
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM properties WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? $this->decode($row) : null;
    }

    public function getByTag(string $tag): array
    {
        if ($tag === 'All') return $this->getAll();
        $stmt = $this->db->prepare(
            'SELECT * FROM properties WHERE tag = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$tag]);
        return array_map([$this, 'decode'], $stmt->fetchAll());
    }

    public function getTags(): array
    {
        $rows = $this->db->query(
            "SELECT DISTINCT tag FROM properties WHERE tag IS NOT NULL ORDER BY tag"
        )->fetchAll(PDO::FETCH_COLUMN);

        $defaults = ['All','Featured','Exclusive','New Listing','Premium',
                     'Investment','Beachfront','Short Let','Luxury','Penthouse'];
        return array_values(array_unique(array_merge($defaults, $rows)));
    }

    public function add(array $data): array
    {
        $id     = generateId('prop');
        $videos = $this->normaliseVideos($data['videos'] ?? []);

        $stmt = $this->db->prepare("
            INSERT INTO properties
                (id, title, location, price, bedrooms, bathrooms, area, image, tag, description, videos, created_at)
            VALUES
                (:id,:title,:location,:price,:bedrooms,:bathrooms,:area,:image,:tag,:description,:videos,:created_at)
        ");
        $stmt->execute([
            ':id'          => $id,
            ':title'       => $data['title'],
            ':location'    => $data['location'],
            ':price'       => $data['price'],
            ':bedrooms'    => (int)($data['bedrooms'] ?? 1),
            ':bathrooms'   => (int)($data['bathrooms'] ?? 1),
            ':area'        => $data['area'] ?? null,
            ':image'       => $data['image'] ?? null,
            ':tag'         => $data['tag'] ?? 'New Listing',
            ':description' => $data['description'] ?? null,
            ':videos'      => json_encode($videos),
            ':created_at'  => date('Y-m-d H:i:s'),
        ]);

        return $this->getById($id);
    }

    public function update(string $id, array $data): ?array
    {
        $existing = $this->getById($id);
        if (!$existing) return null;

        $videos = $this->normaliseVideos($data['videos'] ?? $existing['videos'] ?? []);

        $stmt = $this->db->prepare("
            UPDATE properties SET
                title       = :title,
                location    = :location,
                price       = :price,
                bedrooms    = :bedrooms,
                bathrooms   = :bathrooms,
                area        = :area,
                image       = :image,
                tag         = :tag,
                description = :description,
                videos      = :videos
            WHERE id = :id
        ");
        $stmt->execute([
            ':id'          => $id,
            ':title'       => $data['title'],
            ':location'    => $data['location'],
            ':price'       => $data['price'],
            ':bedrooms'    => (int)($data['bedrooms'] ?? 1),
            ':bathrooms'   => (int)($data['bathrooms'] ?? 1),
            ':area'        => $data['area'] ?? null,
            ':image'       => $data['image'] ?? $existing['image'],
            ':tag'         => $data['tag'] ?? 'New Listing',
            ':description' => $data['description'] ?? null,
            ':videos'      => json_encode($videos),
        ]);

        return $this->getById($id);
    }

    public function delete(string $id): bool
    {
        $property = $this->getById($id);
        if ($property) {
            // Remove uploaded image
            if ($property['image'] && strpos($property['image'], 'uploads/') !== false) {
                $path = ROOT_PATH . '/' . $property['image'];
                if (file_exists($path)) unlink($path);
            }
            // Remove uploaded videos
            foreach ($property['videos'] as $v) {
                if (strpos($v, 'uploads/videos/') !== false) {
                    $path = ROOT_PATH . '/' . $v;
                    if (file_exists($path)) unlink($path);
                }
            }
        }

        $stmt = $this->db->prepare('DELETE FROM properties WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function reset(): array
    {
        // Delete uploaded files
        foreach (glob(UPLOADS_PATH . '*') as $f)       { if (is_file($f)) unlink($f); }
        foreach (glob(UPLOADS_VIDEOS_PATH . '*') as $f){ if (is_file($f)) unlink($f); }

        $this->db->exec('DELETE FROM properties');
        foreach ($this->getDefaultProperties() as $p) {
            $this->db->prepare("
                INSERT INTO properties
                    (id,title,location,price,bedrooms,bathrooms,area,image,tag,description,videos,created_at)
                VALUES
                    (:id,:title,:location,:price,:bedrooms,:bathrooms,:area,:image,:tag,:description,:videos,:created_at)
            ")->execute([
                ':id'          => $p['id'],
                ':title'       => $p['title'],
                ':location'    => $p['location'],
                ':price'       => $p['price'],
                ':bedrooms'    => $p['bedrooms'],
                ':bathrooms'   => $p['bathrooms'],
                ':area'        => $p['area'],
                ':image'       => $p['image'],
                ':tag'         => $p['tag'],
                ':description' => $p['description'],
                ':videos'      => json_encode([]),
                ':created_at'  => date('Y-m-d H:i:s'),
            ]);
        }
        return $this->getAll();
    }

    /** Upload a property image, returns relative path. */
    public function uploadImage(array $file): string
    {
        $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        if (!in_array($file['type'], $allowed, true))
            throw new Exception('Invalid image type. Allowed: JPG, PNG, WebP, GIF');

        if ($file['size'] > 5 * 1024 * 1024)
            throw new Exception('Image too large (max 5 MB)');

        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $name = 'property_' . uniqid() . '.' . $ext;
        $dest = UPLOADS_PATH . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest))
            throw new Exception('Failed to save uploaded image');

        return 'uploads/properties/' . $name;
    }

    /** Upload a property video, returns relative path. */
    public function uploadVideo(array $file): string
    {
        $allowed = ['video/mp4','video/webm','video/quicktime','video/x-msvideo'];
        if (!in_array($file['type'], $allowed, true))
            throw new Exception('Invalid video type. Allowed: MP4, WebM, MOV, AVI');

        if ($file['size'] > 200 * 1024 * 1024)
            throw new Exception('Video too large (max 200 MB)');

        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $name = 'video_' . uniqid() . '.' . $ext;
        $dest = UPLOADS_VIDEOS_PATH . $name;

        if (!move_uploaded_file($file['tmp_name'], $dest))
            throw new Exception('Failed to save uploaded video');

        return 'uploads/videos/' . $name;
    }

    // ── Internals ────────────────────────────────────────────

    private function decode(array $row): array
    {
        $row['videos'] = json_decode($row['videos'] ?? '[]', true) ?: [];
        return $row;
    }

    private function normaliseVideos($videos): array
    {
        if (is_string($videos)) {
            $videos = array_filter(array_map('trim', explode(',', $videos)));
        }
        return array_values(array_filter((array)$videos));
    }

    private function ensureDefaultsExist(): void
    {
        $count = (int)$this->db->query('SELECT COUNT(*) FROM properties')->fetchColumn();
        if ($count === 0) {
            foreach ($this->getDefaultProperties() as $p) {
                $this->db->prepare("
                    INSERT IGNORE INTO properties
                        (id,title,location,price,bedrooms,bathrooms,area,image,tag,description,videos,created_at)
                    VALUES
                        (:id,:title,:location,:price,:bedrooms,:bathrooms,:area,:image,:tag,:description,:videos,:created_at)
                ")->execute([
                    ':id'          => $p['id'],
                    ':title'       => $p['title'],
                    ':location'    => $p['location'],
                    ':price'       => $p['price'],
                    ':bedrooms'    => $p['bedrooms'],
                    ':bathrooms'   => $p['bathrooms'],
                    ':area'        => $p['area'],
                    ':image'       => $p['image'],
                    ':tag'         => $p['tag'],
                    ':description' => $p['description'],
                    ':videos'      => json_encode([]),
                    ':created_at'  => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    private function getDefaultProperties(): array
    {
        return [
            ['id'=>'prop-1','title'=>'The Meridian Penthouse','location'=>'Victoria Island, Lagos','price'=>'$2,450,000','bedrooms'=>4,'bathrooms'=>5,'area'=>'4,200 sq ft','image'=>'assets/images/property-1.jpg','tag'=>'Featured','description'=>'An ultra-modern penthouse with panoramic city views, imported Italian marble floors, and a private rooftop terrace.'],
            ['id'=>'prop-2','title'=>'Azure Waterfront Estate','location'=>'Camps Bay, Cape Town','price'=>'$5,800,000','bedrooms'=>6,'bathrooms'=>7,'area'=>'8,500 sq ft','image'=>'assets/images/property-2.jpg','tag'=>'Exclusive','description'=>'A magnificent waterfront mansion featuring an infinity pool, private beach access, and breathtaking Atlantic Ocean views.'],
            ['id'=>'prop-3','title'=>'Savanna Ridge Villa','location'=>'Karen, Nairobi','price'=>'$1,950,000','bedrooms'=>5,'bathrooms'=>4,'area'=>'6,200 sq ft','image'=>'assets/images/property-3.jpg','tag'=>'New Listing','description'=>'An elegant villa blending modern luxury with the beauty of the African landscape, surrounded by native flora.'],
            ['id'=>'prop-4','title'=>'Heritage Lodge Residence','location'=>'Sandton, Johannesburg','price'=>'$3,200,000','bedrooms'=>5,'bathrooms'=>6,'area'=>'7,100 sq ft','image'=>'assets/images/property-4.jpg','tag'=>'Premium','description'=>'A contemporary lodge-style residence combining stone, glass and natural materials in a secure estate setting.'],
            ['id'=>'prop-5','title'=>'Skyline Tower Suite','location'=>'Eko Atlantic, Lagos','price'=>'$1,750,000','bedrooms'=>3,'bathrooms'=>3,'area'=>'3,800 sq ft','image'=>'assets/images/property-5.jpg','tag'=>'Investment','description'=>'A premium high-rise apartment with stunning city views, rooftop pool access, and world-class amenities.'],
            ['id'=>'prop-6','title'=>'Ocean Pearl Villa','location'=>'Diani Beach, Mombasa','price'=>'₦850,000 / month','bedrooms'=>4,'bathrooms'=>4,'area'=>'5,400 sq ft','image'=>'assets/images/property-6.jpg','tag'=>'Short Let','description'=>'A beachfront paradise available for short-term luxury stays. Infinity pool, chef service, and full concierge.'],
        ];
    }
}
