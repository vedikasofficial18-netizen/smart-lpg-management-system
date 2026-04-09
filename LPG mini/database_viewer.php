<?php
// Database Viewer for Smart LPG Management System
require_once 'config/database.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Get table list
$tables_query = "SHOW TABLES";
$tables_stmt = $db->prepare($tables_query);
$tables_stmt->execute();
$tables = $tables_stmt->fetchAll(PDO::FETCH_COLUMN);

// Handle table selection
$selected_table = $_GET['table'] ?? $tables[0] ?? '';
$action = $_GET['action'] ?? 'view';

// Get table structure
$structure_query = "DESCRIBE `$selected_table`";
$structure_stmt = $db->prepare($structure_query);
$structure_stmt->execute();
$structure = $structure_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get table data
$data_query = "SELECT * FROM `$selected_table` LIMIT 50";
$data_stmt = $db->prepare($data_query);
$data_stmt->execute();
$data = $data_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get record count
$count_query = "SELECT COUNT(*) as total FROM `$selected_table`";
$count_stmt = $db->prepare($count_query);
$count_stmt->execute();
$count = $count_stmt->fetch(PDO::FETCH_ASSOC)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Viewer - Smart LPG Management</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .viewer-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 2rem;
        }
        .table-selector {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        .table-selector select {
            width: 200px;
            padding: 0.8rem;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            color: #fff;
            font-size: 1rem;
        }
        .table-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .info-card {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
        }
        .info-number {
            font-size: 2rem;
            font-weight: bold;
            color: #4a9eff;
        }
        .info-label {
            color: #b0b0b0;
            margin-top: 0.5rem;
        }
        .data-table {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            overflow-x: auto;
        }
        .structure-table {
            background: linear-gradient(145deg, #2a2a2a, #1f1f1f);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }
        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .table th {
            background: rgba(74, 158, 255, 0.1);
            color: #4a9eff;
            font-weight: 600;
        }
        .table tr:hover {
            background: rgba(255, 255, 255, 0.05);
        }
        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .btn-view {
            background: linear-gradient(45deg, #4a9eff, #0066cc);
            border: none;
            color: white;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(74, 158, 255, 0.4);
        }
        .btn-view.active {
            background: linear-gradient(45deg, #28a745, #20c997);
        }
        .sql-query {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 1rem;
            color: #4a9eff;
            font-family: 'Courier New', monospace;
            margin: 1rem 0;
            overflow-x: auto;
        }
    </style>
</head>
<body>
    <div class="viewer-container">
        <h1 style="color: #4a9eff; text-align: center; margin-bottom: 2rem;">
            🗄️ Database Viewer - Smart LPG Management
        </h1>
        
        <!-- Table Selector -->
        <div class="table-selector">
            <label style="color: #b0b0b0; margin-right: 1rem;">Select Table:</label>
            <select onchange="window.location.href='?table=' + this.value">
                <?php foreach ($tables as $table): ?>
                    <option value="<?php echo $table; ?>" <?php echo $table === $selected_table ? 'selected' : ''; ?>>
                        <?php echo $table; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <!-- Table Information -->
        <div class="table-info">
            <div class="info-card">
                <div class="info-number"><?php echo $count; ?></div>
                <div class="info-label">Total Records</div>
            </div>
            <div class="info-card">
                <div class="info-number"><?php echo count($structure); ?></div>
                <div class="info-label">Columns</div>
            </div>
            <div class="info-card">
                <div class="info-number"><?php echo $selected_table; ?></div>
                <div class="info-label">Current Table</div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="?table=<?php echo $selected_table; ?>&action=view" class="btn-view <?php echo $action === 'view' ? 'active' : ''; ?>">
                📊 View Data
            </a>
            <a href="?table=<?php echo $selected_table; ?>&action=structure" class="btn-view <?php echo $action === 'structure' ? 'active' : ''; ?>">
                🏗️ View Structure
            </a>
            <a href="index.php" class="btn-view">
                🔙 Back to App
            </a>
        </div>
        
        <?php if ($action === 'structure'): ?>
            <!-- Table Structure -->
            <div class="structure-table">
                <h3 style="color: #4a9eff; margin-bottom: 1.5rem;">🏗️ Table Structure</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Field</th>
                            <th>Type</th>
                            <th>Null</th>
                            <th>Key</th>
                            <th>Default</th>
                            <th>Extra</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($structure as $column): ?>
                            <tr>
                                <td style="color: #ffc107;"><?php echo $column['Field']; ?></td>
                                <td><?php echo $column['Type']; ?></td>
                                <td><?php echo $column['Null']; ?></td>
                                <td style="color: #4a9eff;"><?php echo $column['Key']; ?></td>
                                <td><?php echo $column['Default'] ?: 'NULL'; ?></td>
                                <td><?php echo $column['Extra']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <!-- Table Data -->
            <div class="data-table">
                <h3 style="color: #4a9eff; margin-bottom: 1.5rem;">📊 Table Data (First 50 records)</h3>
                
                <div class="sql-query">
                    Query: SELECT * FROM <?php echo $selected_table; ?> LIMIT 50
                </div>
                
                <?php if (empty($data)): ?>
                    <p style="text-align: center; color: #666; padding: 2rem;">No records found in this table.</p>
                <?php else: ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <?php foreach (array_keys($data[0]) as $column): ?>
                                    <th><?php echo $column; ?></th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data as $row): ?>
                                <tr>
                                    <?php foreach ($row as $value): ?>
                                        <td><?php echo htmlspecialchars($value ?? 'NULL'); ?></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php if ($count > 50): ?>
                        <p style="text-align: center; color: #b0b0b0; margin-top: 1rem;">
                            Showing 50 of <?php echo $count; ?> total records
                        </p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
        
        <!-- Quick SQL Examples -->
        <div class="data-table" style="margin-top: 2rem;">
            <h3 style="color: #4a9eff; margin-bottom: 1.5rem;">💡 Useful SQL Queries</h3>
            <div class="sql-query">
                -- View all users
                SELECT * FROM users;
            </div>
            <div class="sql-query">
                -- View pending bookings
                SELECT * FROM bookings WHERE status = 'pending';
            </div>
            <div class="sql-query">
                -- View user with bookings
                SELECT u.name, u.email, b.booking_id, b.status 
                FROM users u JOIN bookings b ON u.id = b.user_id;
            </div>
            <div class="sql-query">
                -- View gas usage statistics
                SELECT AVG(estimated_days) as avg_duration, 
                       AVG(family_members) as avg_family_size 
                FROM gas_usage;
            </div>
        </div>
    </div>
</body>
</html>
