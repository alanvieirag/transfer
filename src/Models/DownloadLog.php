<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class DownloadLog
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($fileId, $ipAddress, $userAgent)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO download_logs (file_id, ip_address, user_agent) 
                VALUES (?, ?, ?)
            ");
            
            $stmt->execute([$fileId, $ipAddress, $userAgent]);
            
            return [
                'success' => true,
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao criar log de download'];
        }
    }
    
    public function findByFileId($fileId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM download_logs 
            WHERE file_id = ? 
            ORDER BY download_date DESC
        ");
        $stmt->execute([$fileId]);
        return $stmt->fetchAll();
    }
    
    public function getAll()
    {
        $stmt = $this->db->prepare("
            SELECT dl.*, f.original_filename 
            FROM download_logs dl
            JOIN files f ON dl.file_id = f.id
            ORDER BY dl.download_date DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function getStats()
    {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total_downloads,
                    COUNT(DISTINCT file_id) as unique_files_downloaded,
                    COUNT(DISTINCT ip_address) as unique_visitors
                FROM download_logs
            ");
            $stmt->execute();
            return $stmt->fetch();
        } catch (\Exception $e) {
            return null;
        }
    }
    
    public function getRecentDownloads($limit = 10)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT dl.*, f.original_filename 
                FROM download_logs dl
                JOIN files f ON dl.file_id = f.id
                ORDER BY dl.download_date DESC
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
    
    public function getDownloadsByDate($startDate, $endDate = null)
    {
        try {
            if ($endDate === null) {
                $endDate = date('Y-m-d H:i:s');
            }
            
            $stmt = $this->db->prepare("
                SELECT 
                    DATE(download_date) as date,
                    COUNT(*) as downloads
                FROM download_logs 
                WHERE download_date BETWEEN ? AND ?
                GROUP BY DATE(download_date)
                ORDER BY date
            ");
            
            $stmt->execute([$startDate, $endDate]);
            return $stmt->fetchAll();
            
        } catch (\Exception $e) {
            return [];
        }
    }
    
    public function getTopDownloadedFiles($limit = 10)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    f.original_filename,
                    f.download_count,
                    COUNT(dl.id) as log_count
                FROM files f
                LEFT JOIN download_logs dl ON f.id = dl.file_id
                GROUP BY f.id
                ORDER BY f.download_count DESC
                LIMIT ?
            ");
            
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
            
        } catch (\Exception $e) {
            return [];
        }
    }
    
    public function deleteOldLogs($daysOld = 90)
    {
        try {
            $cutoffDate = date('Y-m-d H:i:s', strtotime("-{$daysOld} days"));
            
            $stmt = $this->db->prepare("
                DELETE FROM download_logs 
                WHERE download_date < ?
            ");
            
            $stmt->execute([$cutoffDate]);
            
            return [
                'success' => true,
                'deleted_count' => $stmt->rowCount()
            ];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao excluir logs antigos'];
        }
    }
    
    public function getUniqueVisitorsByPeriod($period = 'day')
    {
        try {
            $groupBy = match($period) {
                'hour' => 'strftime("%Y-%m-%d %H:00:00", download_date)',
                'day' => 'DATE(download_date)',
                'week' => 'strftime("%Y-W%W", download_date)',
                'month' => 'strftime("%Y-%m", download_date)',
                default => 'DATE(download_date)'
            };
            
            $stmt = $this->db->prepare("
                SELECT 
                    {$groupBy} as period,
                    COUNT(DISTINCT ip_address) as unique_visitors
                FROM download_logs 
                GROUP BY {$groupBy}
                ORDER BY period DESC
                LIMIT 30
            ");
            
            $stmt->execute();
            return $stmt->fetchAll();
            
        } catch (\Exception $e) {
            return [];
        }
    }
}
