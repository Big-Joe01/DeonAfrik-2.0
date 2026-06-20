<?php
/**
 * Contact / Inquiry Handler – MySQL backend
 */

require_once __DIR__ . '/../classes/Database.php';

class Contact
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function submit(array $data): array
    {
        $errors = $this->validate($data);
        if (!empty($errors)) return ['success' => false, 'errors' => $errors];

        $id = generateId('inq');
        $stmt = $this->db->prepare("
            INSERT INTO contacts (id, name, email, phone, property_interest, message, is_read, created_at)
            VALUES (:id, :name, :email, :phone, :interest, :message, 0, NOW())
        ");
        $stmt->execute([
            ':id'      => $id,
            ':name'    => sanitize($data['name']),
            ':email'   => sanitize($data['email']),
            ':phone'   => sanitize($data['phone'] ?? ''),
            ':interest'=> sanitize($data['property_interest'] ?? ''),
            ':message' => sanitize($data['message']),
        ]);

        $this->sendNotification($this->getById($id));

        return ['success' => true, 'message' => 'Thank you for your inquiry. Our team will contact you shortly.'];
    }

    public function getAll(): array
    {
        return $this->db->query(
            'SELECT * FROM contacts ORDER BY created_at DESC'
        )->fetchAll();
    }

    public function getById(string $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM contacts WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function markAsRead(string $id): bool
    {
        $stmt = $this->db->prepare('UPDATE contacts SET is_read = 1 WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function delete(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM contacts WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->rowCount() > 0;
    }

    public function getUnreadCount(): int
    {
        return (int)$this->db->query(
            'SELECT COUNT(*) FROM contacts WHERE is_read = 0'
        )->fetchColumn();
    }

    // ── Internals ────────────────────────────────────────────

    private function validate(array $data): array
    {
        $errors = [];
        if (empty($data['name']))    $errors['name']    = 'Name is required';
        if (empty($data['email']))   $errors['email']   = 'Email is required';
        elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))
                                     $errors['email']   = 'Invalid email address';
        if (empty($data['message'])) $errors['message'] = 'Message is required';
        return $errors;
    }

    private function sendNotification(?array $inquiry): void
    {
        if (!$inquiry) return;
        $to      = SITE_EMAIL;
        $subject = "New Inquiry from {$inquiry['name']}";
        $body    = "Name:    {$inquiry['name']}\n"
                 . "Email:   {$inquiry['email']}\n"
                 . "Phone:   {$inquiry['phone']}\n"
                 . "Interest:{$inquiry['property_interest']}\n\n"
                 . "Message:\n{$inquiry['message']}";
        $headers = "From: noreply@deonafrik.com\r\nReply-To: {$inquiry['email']}\r\n";
        // Uncomment in production
        // mail($to, $subject, $body, $headers);
    }
}
