<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
</head>
<body>
    <style>
    </style>
    <form action="" method="POST">
        <div class="head">
            <div class="icon">📘</div>
            <small>BOOK MANAGEMENT</small>
            <h1>Add Book</h1>
            <span>Add a new title and set its copy count.</span>
            <button type="reset" class="close">✕</button>
        </div>
        <p>Book Information</p>
        <label for="BookTitle">Book Title <b>*</b></label>
        <input type="text" id="BookTitle" name="BookName" placeholder="Enter Book Title" required>
        <label for="Author">Author <b>*</b></label>
        <input type="text" id="Author" name="Author" placeholder="Enter Author Name" required>
        <label for="Category">Category <b>*</b></label>
        <select id="Category" name="CategoryID" required>
            <option value="">Select Category</option>
            <option value="1">Fiction</option>
            <option value="2">Fantasy</option>
            <option value="3">Science Fiction</option>
            <option value="4">Mystery</option>
            <option value="5">Technology</option>
            <option value="6">Self-Help</option>
            <option value="7">Science</option>
            <option value="8">History</option>
            <option value="9">Business</option>
            <option value="10">Children</option>
        </select>
        <label for="Publisher">Publisher</label>
        <input type="text" id="Publisher" name="Publisher" placeholder="Enter Publisher">
        <label for="PublicationYear">Publication Year</label>
        <input type="number" id="PublicationYear" name="PublicationYear" placeholder="e.g., 2024">
        <label for="BookID">Book ID <b>*</b></label>
        <input type="text" id="BookID" name="BookID" placeholder="e.g., BK-0422" required>
        <h2>Inventory &amp; Circulation</h2>
        <label for="ShelfLocation">Shelf Location <b>*</b></label>
        <input type="text" id="ShelfLocation" name="ShelfLocation" placeholder="e.g., Shelf A-03" required>
        <label for="TotalQuantity">Total Copies <b>*</b></label>
        <input type="number" id="TotalQuantity" name="TotalQuantity" min="0" placeholder="Enter Copy Count" required>
        <label for="Status">Status <b>*</b></label>
        <select name="Status" id="Status" required>
            <option value="">Select Status</option>
            <option value="Available">Available</option>
            <option value="Not Available">Not Available</option>
        </select>
        <div class="line"></div>
        <span class="note">* Required fields</span>
        <button type="reset" class="cancel">Cancel</button>
        <button type="submit" class="add">+ Add Book</button>
    </form>
</body>
</html>
