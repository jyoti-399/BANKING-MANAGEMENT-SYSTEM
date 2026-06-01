<?php
require_once __DIR__ . '/../../includes/Database.php';

class AccountModel {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getBalance($accountNo) {
        $stmt = $this->db->prepare("SELECT balance FROM accounts WHERE account_no = ?");
        $stmt->execute([$accountNo]);
        $res = $stmt->fetch();
        return $res ? $res['balance'] : 0;
    }

    public function transfer($fromAcc, $toAcc, $amount, $description) {
        try {
            $this->db->beginTransaction();

            // 1. Check Daily Limit
            $stmt = $this->db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'daily_transfer_limit'");
            $stmt->execute();
            $limit = (float)$stmt->fetchColumn() ?: 50000;

            $stmt = $this->db->prepare("SELECT SUM(amount) as total FROM transactions WHERE from_account = ? AND DATE(created_at) = CURDATE() AND status != 'Failed'");
            $stmt->execute([$fromAcc]);
            $dailyTotal = $stmt->fetch()['total'] ?: 0;
            
            if ($dailyTotal + $amount > $limit) {
                throw new Exception("Daily transfer limit of ₹ " . number_format($limit, 2) . " reached.");
            }

            // 2. Check balance
            $stmt = $this->db->prepare("SELECT balance FROM accounts WHERE account_no = ? FOR UPDATE");
            $stmt->execute([$fromAcc]);
            $from = $stmt->fetch();

            if (!$from || $from['balance'] < $amount) {
                throw new Exception("Insufficient balance.");
            }

            // 3. Check if recipient exists
            $stmt = $this->db->prepare("SELECT balance FROM accounts WHERE account_no = ? FOR UPDATE");
            $stmt->execute([$toAcc]);
            $to = $stmt->fetch();

            if (!$to) {
                throw new Exception("Recipient account not found.");
            }

            // 4. Handle Large Transactions (Threshold check)
            $stmt = $this->db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = 'approval_threshold'");
            $stmt->execute();
            $threshold = (float)$stmt->fetchColumn() ?: 10000;

            $status = 'Completed';
            if ($amount > $threshold) {
                $status = 'Pending';
                $description .= " (Awaiting Manager Approval)";
            }

            if ($status == 'Completed') {
                // Deduct from sender
                $stmt = $this->db->prepare("UPDATE accounts SET balance = balance - ? WHERE account_no = ?");
                $stmt->execute([$amount, $fromAcc]);

                // Add to recipient
                $stmt = $this->db->prepare("UPDATE accounts SET balance = balance + ? WHERE account_no = ?");
                $stmt->execute([$amount, $toAcc]);
            }

            // 5. Log transaction
            $stmt = $this->db->prepare("INSERT INTO transactions (from_account, to_account, amount, type, description, status) VALUES (?, ?, ?, 'Transfer', ?, ?)");
            $stmt->execute([$fromAcc, $toAcc, $amount, $description, $status]);

            $this->db->commit();
            return ['success' => true, 'status' => $status];
        } catch (Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function getTransactions($accountNo, $limit = 5) {
        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE from_account = ? OR to_account = ? ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$accountNo, $accountNo, $limit]);
        return $stmt->fetchAll();
    }
}
