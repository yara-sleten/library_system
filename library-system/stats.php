<!-- صقحة الاحصائيات -->
<?php

require_once 'Database.php';
require_once 'Book.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books Statistics</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }
        
        .header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }
        
        .back-btn {
            display: inline-block;
            background: #3498db;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        
        .back-btn:hover {
            background: #2980b9;
        }
        
        .stats-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .stats-table th,
        .stats-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }
        
        .stats-table th {
            background: #2c3e50;
            color: white;
            font-size: 1.1rem;
        }
        
        .stats-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        
        .stats-table tr:hover {
            background: #e3f2fd;
        }
        
        .total-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .no-data {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 10px;
            font-size: 1.1rem;
            color: #7f8c8d;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-btn">⬅ Back to Main Page</a>
        
        <div class="header">
            <h1>📊 Books Statistics</h1>
            <p>Number of books in each category</p>
        </div>
        
        <?php
        try {
            // استدعاء دالة الإحصائية
            $book = new Book();
            $stats = $book->getBooksCountByCategory();
            
            if (!empty($stats)) {
                echo '<table class="stats-table">';
                echo '<tr>
                        <th>Category Name</th>
                        <th>Description</th>
                        <th>Number of Books</th>
                      </tr>';
                
                $totalBooks = 0;
                foreach ($stats as $category) {
                    echo '<tr>';
                    echo '<td>' . htmlspecialchars($category['category_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($category['description'] ?? 'No description') . '</td>';
                    echo '<td><strong>' . $category['books_count'] . '</strong></td>';
                    echo '</tr>';


$totalBooks += $category['books_count'];
                }
                
                echo '</table>';
                
                // عرض المجموع الكلي
                echo '<div class="total-section">';
                echo '📚 Total number of books in all categories: <span style="color: #e74c3c; font-size: 1.3rem;">' . $totalBooks . '</span>';
                echo '</div>';
                
            } else {
                echo '<div class="no-data">';
                echo '📭 No data available for statistics';
                echo '</div>';
            }
            
        } catch (Exception $e) {
            echo '<div class="no-data" style="color: #e74c3c;">';
            echo '❌ Error: ' . htmlspecialchars($e->getMessage());
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>