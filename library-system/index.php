<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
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
            max-width: 1200px;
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
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }
        
        /* Statistics Section */
        .stats-section {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        
        .stats-form {
            text-align: center;
        }
        
        .stats-btn {
            background: #9b59b6;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .stats-btn:hover {
            background: #8e44ad;
        }
        
        /* Sections */
        .section {
            background: white;
            margin-bottom: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        
        .section-header {
            background: #2c3e50;
            color: white;
            padding: 15px 20px;
            font-size: 1.3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .section-buttons {
            display: flex;
            gap: 10px;
        }
        
        .section-btn {
            background: #3498db;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s ease;
        }
        
        .section-btn:hover {
            background: #2980b9;
        }
        
        .section-content {
            padding: 0;
        }
        
        /* Books Search & Filter Section */
        .books-forms {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            margin-bottom: 30px;
        }
        
        .form-group {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3498db;
        }
        
        .form-group h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .form-row input, 
        .form-row select {
            padding: 10px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            min-width: 150px;


}
        
        .form-row input:focus, 
        .form-row select:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .submit-btn {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s ease;
        }
        
        .submit-btn:hover {
            background: #219a52;
        }
        
        .sort-btn {
            background: #e67e22;
        }
        
        .sort-btn:hover {
            background: #d35400;
        }
        
        label {
            font-weight: bold;
            color: #2c3e50;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Main Header -->
        <div class="header">
            <h1>📚 Library Management System</h1>
            <p>Manage books, authors and categories with ease and efficiency</p>
        </div>
        

        <!-- Authors Section -->
        <div class="section">
            <div class="section-header">
                <span>👥 Authors Management</span>
                <div class="section-buttons">
                    <a href="add_author.php" class="section-btn">➕ Add Author</a>
                </div>
            </div>
            <div class="section-content">

            <!-- استدعاء جدول المؤلفين من كلاس book -->
                <?php
                require_once 'author.php';
                $author = new Author();
                $author->tableAuthor();
                ?>
            </div>
        </div>

        <!-- Categories Section -->
        <div class="section">
            <div class="section-header">
                <span>📁 Categories Management</span>
                <div class="section-buttons">
                    <a href="add_cate.php" class="section-btn">➕ Add Category</a>
                </div>
            </div>
            <div class="section-content">

            <!-- استدعاء جدول الفئات من كلاس book -->
                <?php
                require_once 'Category.php';
                $category = new Category();
                $category->tableCate();
                ?>
            </div>
        </div>

        <!-- Books Search & Filter Forms -->
        <div class="books-forms">
            <!-- Search Form -->
            <div class="form-group">
                <h3>🔍 Search Books</h3>
                <form method="GET" action="search_book.php">
                    <div class="form-row">
                        <input type="text" name="search_keyword" placeholder="Enter keyword to search in titles...">
                        <button type="submit" name="search_books" class="submit-btn">Search</button>
                    </div>
                </form>
            </div>
            
            <!-- Filter Form -->
            <div class="form-group">
                <h3>📊 Filter Books</h3>
                <form method="GET" action="filter_book.php">
                    <div class="form-row">
                        <input type="text" name="authorId" placeholder="Author ID">
                        <input type="text" name="categoryId" placeholder="Category ID">
                        <input type="text" name="year" placeholder="Publish Year">
                        <button type="submit" name="filter_books" class="submit-btn">Filter</button>
                    </div>


</form>
            </div>
            
            <!-- Sort Form -->
            <div class="form-group">
                <h3>📈 Sort Books</h3>
                <form method="GET" action="">
                    <div class="form-row">
                        <label>Sort by:</label>
                        <select name="sort_by">
                            <option value="title">Title</option>
                            <option value="publish_year">Publish Year</option>
                        </select>
                        
                        <label>Order:</label>
                        <select name="order">
                            <option value="ASC">Ascending</option>
                            <option value="DESC">Descending</option>
                        </select>
                        
                        <button type="submit" name="sort_books" class="submit-btn sort-btn">🔃 Apply Sort</button>
                    </div>
                </form>
            </div>
        </div>

         <!-- Statistics Section -->
         <div class="stats-section">
            <div class="stats-form">
                <h3>📈 Books Statistics - Number of Books in Each Category</h3>
                <form method="GET" action="stats.php">
                    <button type="submit"  class="stats-btn">📊 Show Books Statistics</button>
                </form>
            </div>
        </div>

        <!-- Books Section -->
        <div class="section">
            <div class="section-header">
                <span>📖 Books Management</span>
                <div class="section-buttons">
                    <a href="add_book.php" class="section-btn">➕ Add Book</a>
                </div>
            </div>
            <div class="section-content">

            <!-- استدعاء جدول الكتب من كلاس book -->
                <?php
                require_once 'Book.php';
                $book = new Book();
                $book->tableBook();
                ?>
            </div>
        </div>
    </div>
</body>
</html>