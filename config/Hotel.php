<?php
// =============================================
//  HOTEL CLASS — CRUD OPERATIONS VIA PDO
// =============================================
require_once __DIR__ . '/../config/db.php';

class Hotel {

    private PDO $pdo;

    public function __construct() {
        $this->pdo = getConnection();
    }

    // ==========================================
    //  ROOMS
    // ==========================================

    /** SELECT — Get all rooms */
    public function getAllRooms(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms ORDER BY number ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** SELECT — Get available rooms only */
    public function getAvailableRooms(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE status = 'available' ORDER BY price ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** SELECT — Get one room by ID */
    public function getRoomById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM rooms WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** INSERT — Add a new room */
    public function addRoom(string $number, string $type, float $price, string $description, ?string $image = null): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO rooms (number, type, price, description, image) VALUES (:number, :type, :price, :description, :image)"
        );
        return $stmt->execute([
            ':number'      => $number,
            ':type'        => $type,
            ':price'       => $price,
            ':description' => $description,
            ':image'       => $image,
        ]);
    }

    /** UPDATE — Update room details */
    public function updateRoom(int $id, string $number, string $type, float $price, string $status, string $description, ?string $image = null): bool {
        if ($image !== null) {
            $stmt = $this->pdo->prepare(
                "UPDATE rooms SET number=:number, type=:type, price=:price,
                 status=:status, description=:description, image=:image WHERE id=:id"
            );
            return $stmt->execute([':id'=>$id,':number'=>$number,':type'=>$type,':price'=>$price,':status'=>$status,':description'=>$description,':image'=>$image]);
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE rooms SET number=:number, type=:type, price=:price,
                 status=:status, description=:description WHERE id=:id"
            );
            return $stmt->execute([':id'=>$id,':number'=>$number,':type'=>$type,':price'=>$price,':status'=>$status,':description'=>$description]);
        }
    }

    /** DELETE — Remove a room */
    public function deleteRoom(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM rooms WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    //  VISITORS
    // ==========================================

    /** SELECT — Get all visitors */
    public function getAllVisitors(): array {
        $stmt = $this->pdo->prepare("SELECT id, name, email, phone, created_at FROM visitors ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** SELECT — Get visitor by ID */
    public function getVisitorById(int $id): array|false {
        $stmt = $this->pdo->prepare("SELECT id, name, email, phone, created_at FROM visitors WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    /** SELECT — Get visitor by email */
    public function getVisitorByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM visitors WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /** INSERT — Register a new visitor */
    public function registerVisitor(string $name, string $email, string $phone, string $password): bool {
        $hashed = $password;
        $stmt = $this->pdo->prepare(
            "INSERT INTO visitors (name, email, phone, password) VALUES (:name, :email, :phone, :password)"
        );
        return $stmt->execute([
            ':name'     => $name,
            ':email'    => $email,
            ':phone'    => $phone,
            ':password' => $hashed,
        ]);
    }

    /** UPDATE — Update visitor profile */
    public function updateVisitor(int $id, string $name, string $phone): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE visitors SET name = :name, phone = :phone WHERE id = :id"
        );
        return $stmt->execute([':id' => $id, ':name' => $name, ':phone' => $phone]);
    }

    /** DELETE — Remove a visitor */
    public function deleteVisitor(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM visitors WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    //  RESERVATIONS
    // ==========================================

    /** SELECT — Get all reservations with visitor and room info */
    public function getAllReservations(): array {
        $stmt = $this->pdo->prepare("
            SELECT r.*, v.name AS visitor_name, v.email AS visitor_email,
                   rm.number AS room_number, rm.type AS room_type
            FROM reservations r
            JOIN visitors v  ON r.visitor_id = v.id
            JOIN rooms    rm ON r.room_id    = rm.id
            ORDER BY r.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** SELECT — Get reservations for one visitor */
    public function getReservationsByVisitor(int $visitorId): array {
        $stmt = $this->pdo->prepare("
            SELECT r.*, rm.number AS room_number, rm.type AS room_type
            FROM reservations r
            JOIN rooms rm ON r.room_id = rm.id
            WHERE r.visitor_id = :visitor_id
            ORDER BY r.check_in DESC
        ");
        $stmt->execute([':visitor_id' => $visitorId]);
        return $stmt->fetchAll();
    }

    /** INSERT — Create a new reservation */
    public function createReservation(int $visitorId, int $roomId, string $checkIn, string $checkOut): bool|string {
        // Calculate price
        $room = $this->getRoomById($roomId);
        if (!$room) return "Room not found.";

        $nights = (strtotime($checkOut) - strtotime($checkIn)) / 86400;
        if ($nights <= 0) return "Check-out must be after check-in.";

        $totalPrice = $nights * $room['price'];

        $stmt = $this->pdo->prepare("
            INSERT INTO reservations (visitor_id, room_id, check_in, check_out, total_price)
            VALUES (:visitor_id, :room_id, :check_in, :check_out, :total_price)
        ");
        $ok = $stmt->execute([
            ':visitor_id'  => $visitorId,
            ':room_id'     => $roomId,
            ':check_in'    => $checkIn,
            ':check_out'   => $checkOut,
            ':total_price' => $totalPrice,
        ]);

        if ($ok) {
            // Mark room as reserved
            $this->pdo->prepare("UPDATE rooms SET status = 'reserved' WHERE id = :id")
                      ->execute([':id' => $roomId]);
        }

        return $ok;
    }

    /** UPDATE — Change reservation status */
    public function updateReservationStatus(int $id, string $status): bool {
        $stmt = $this->pdo->prepare(
            "UPDATE reservations SET status = :status WHERE id = :id"
        );
        return $stmt->execute([':status' => $status, ':id' => $id]);
    }

    /** DELETE — Cancel (delete) a reservation */
    public function deleteReservation(int $id): bool {
        // Free the room first
        $stmt = $this->pdo->prepare("SELECT room_id FROM reservations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        if ($res) {
            $this->pdo->prepare("UPDATE rooms SET status = 'available' WHERE id = :id")
                      ->execute([':id' => $res['room_id']]);
        }

        $stmt = $this->pdo->prepare("DELETE FROM reservations WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    //  SERVICES
    // ==========================================

    /** SELECT — Get all services */
    public function getAllServices(): array {
        $stmt = $this->pdo->prepare("SELECT * FROM services ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** INSERT — Add a service */
    public function addService(string $name, string $description, float $price, ?string $image = null): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO services (name, description, price, image) VALUES (:name, :description, :price, :image)"
        );
        return $stmt->execute([':name' => $name, ':description' => $description, ':price' => $price, ':image' => $image]);
    }

    /** UPDATE — Edit a service */
    public function updateService(int $id, string $name, string $description, float $price, ?string $image = null): bool {
        if ($image !== null) {
            $stmt = $this->pdo->prepare(
                "UPDATE services SET name=:name, description=:description, price=:price, image=:image WHERE id=:id"
            );
            return $stmt->execute([':id'=>$id,':name'=>$name,':description'=>$description,':price'=>$price,':image'=>$image]);
        } else {
            $stmt = $this->pdo->prepare(
                "UPDATE services SET name=:name, description=:description, price=:price WHERE id=:id"
            );
            return $stmt->execute([':id'=>$id,':name'=>$name,':description'=>$description,':price'=>$price]);
        }
    }

    /** DELETE — Remove a service */
    public function deleteService(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    //  PAYMENTS
    // ==========================================

    /** INSERT — Record a payment */
    public function addPayment(int $reservationId, float $amount, string $method): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO payments (reservation_id, amount, method) VALUES (:reservation_id, :amount, :method)"
        );
        $ok = $stmt->execute([
            ':reservation_id' => $reservationId,
            ':amount'         => $amount,
            ':method'         => $method,
        ]);
        if ($ok) {
            $this->updateReservationStatus($reservationId, 'confirmed');
        }
        return $ok;
    }

    /** SELECT — Get all payments */
    public function getAllPayments(): array {
        $stmt = $this->pdo->prepare("
            SELECT p.*, v.name AS visitor_name, rm.number AS room_number
            FROM payments p
            JOIN reservations r ON p.reservation_id = r.id
            JOIN visitors v     ON r.visitor_id = v.id
            JOIN rooms rm       ON r.room_id    = rm.id
            ORDER BY p.paid_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // ==========================================
    //  ADMINS
    // ==========================================

    /** SELECT — Get admin by email */
    public function getAdminByEmail(string $email): array|false {
        $stmt = $this->pdo->prepare("SELECT * FROM admins WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    /** SELECT — Get all admins */
    public function getAllAdmins(): array {
        $stmt = $this->pdo->prepare("SELECT id, name, email, created_at FROM admins ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** INSERT — Add admin */
    public function addAdmin(string $name, string $email, string $password): bool {
        $hashed = $password;
        $stmt = $this->pdo->prepare(
            "INSERT INTO admins (name, email, password) VALUES (:name, :email, :password)"
        );
        return $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hashed]);
    }

    /** DELETE — Remove admin */
    public function deleteAdmin(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM admins WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ==========================================
    //  DASHBOARD STATS
    // ==========================================

    /** SELECT — Aggregated stats for dashboard */
    public function getDashboardStats(): array {
        $stats = [];

        $queries = [
            'total_rooms'        => "SELECT COUNT(*) FROM rooms",
            'available_rooms'    => "SELECT COUNT(*) FROM rooms WHERE status = 'available'",
            'total_visitors'     => "SELECT COUNT(*) FROM visitors",
            'total_reservations' => "SELECT COUNT(*) FROM reservations",
            'pending_reservations' => "SELECT COUNT(*) FROM reservations WHERE status = 'pending'",
            'total_revenue'      => "SELECT COALESCE(SUM(amount), 0) FROM payments",
        ];

        foreach ($queries as $key => $sql) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $stats[$key] = $stmt->fetchColumn();
        }

        return $stats;
    }
}
?>