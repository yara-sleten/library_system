<!-- فورم اضافة كتاب جديد..صفحة اضافة كتاب -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book - Library System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .form-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }
        
        .form-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .form-header h1 {
            color: #2c3e50;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .form-header p {
            color: #7f8c8d;
            font-size: 1rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-group input[type="file"] {
            padding: 10px;
        }
        
        .submit-btn {
            width: 100%;
            background: #27ae60;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
            margin-top: 10px;
        }
        
        .submit-btn:hover {
            background: #219a52;
        }
        
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #3498db;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .file-info {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>📖 Add New Book</h1>
            <p>Add a new book to your library collection</p>
        </div>
        
        <form action="Book.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Book Title</label>
                <input type="text" id="title" name="title" placeholder="Enter book title" required>
            </div>
            
            <div class="form-group">
                <label for="author_id">Author ID</label>
                <input type="number" id="author_id" name="author_id" placeholder="Enter author ID" required>
            </div>
            
            <div class="form-group">
                <label for="category_id">Category ID</label>


<input type="number" id="category_id" name="category_id" placeholder="Enter category ID" required>
            </div>
            
            <div class="form-group">
                <label for="publish_year">Publish Year</label>
                <input type="number" id="publish_year" name="publish_year" placeholder="Enter publish year" 
                       min="1900" max="2030" required>
            </div>
            
            <div class="form-group">
                <label for="myFile">Book Cover Image</label>
                <input type="file" id="myFile" name="myFile" accept="image/*" required>
                <div class="file-info">Supported formats: JPG, PNG, GIF</div>
            </div>
            
            <button type="submit" name="add_book" class="submit-btn">📚 Add Book</button>
        </form>
        
        <a href="index.php" class="back-link">← Back to Main Page</a>
    </div>
</body>
</html>