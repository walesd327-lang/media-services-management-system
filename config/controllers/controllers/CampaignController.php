<?php
// File: controllers/CampaignController.php - Handles Media Campaign Requests
class CampaignController {
    private mysqli $conn;

    public function __construct(mysqli $dbConnection) {
        $this->conn = $dbConnection;
    }

    /**
     * Creates a new media service campaign request for an authenticated client.
     */
    public function createCampaignOrder(int $clientId, int $serviceId, string $brief, string $deadline, bool $isRush): array {
        if (empty(trim($brief)) || empty($deadline)) {
            return ["success" => false, "message" => "Campaign brief and deadline are required."];
        }

        $status = "Pending";
        $rushFlag = $isRush ? 1 : 0;

        $stmt = $this->conn->prepare(
            "INSERT INTO campaign_orders (client_id, service_id, brief_text, deadline, is_rush, status) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iissis", $clientId, $serviceId, $brief, $deadline, $rushFlag, $status);

        if ($stmt->execute()) {
            return ["success" => true, "order_id" => $this->conn->insert_id];
        }
        return ["success" => false, "message" => "Failed to submit campaign request."];
    }
}
?>
