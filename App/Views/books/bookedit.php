<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book</title>
</head>
<body>
    <style>
* { box-sizing: border-box; }
body { margin: 0; padding: 24px; background: #6f8a82; font-family: Inter, Arial, sans-serif; color: #17352c; }
form {
  max-width: 600px; margin: auto; padding: 0 24px;
  background: #fff; border-radius: 14px;
  display: grid; grid-template-columns: repeat(6, 1fr); column-gap: 14px;
}
.head, h2, form p, .line { grid-column: 1 / -1; }
.head { position: relative; margin: 0 -24px; padding: 20px 24px 16px 82px; border-bottom: 1px solid #e3e9e7; }
.icon { position: absolute; left: 24px; top: 20px; width: 44px; height: 44px; border-radius: 10px; background: #e5f0ec; display: grid; place-items: center; }
.head small { font-size: 11px; font-weight: 700; letter-spacing: 1px; color: #1b5e4b; }
h1 { margin: 2px 0 4px; font-size: 24px; }
.head span { font-size: 13px; color: #6b7a75; }
.close { position: absolute; right: 24px; top: 20px; width: 34px; height: 34px; border: 0; border-radius: 8px; background: #eef4f2; cursor: pointer; }
form p { margin: 18px 0 0; font-size: 15px; font-weight: 700; }
h2 { font-size: 15px; margin: 20px 0 0; padding-top: 16px; border-top: 1px solid #e3e9e7; }

label { font-size: 12px; font-weight: 600; margin: 14px 0 6px; }
label b, .note { color: #c0392b; }
input, select {
  width: 100%; height: 38px; padding: 0 10px;
  border: 1px solid #d8e0dd; border-radius: 8px; background: #fff; font: inherit; font-size: 13px;
}
input:focus, select:focus { outline: 2px solid #1b5e4b; }

/* Hai cột */
label[for="BookTitle"], #BookTitle, label[for="Category"], #Category,
label[for="PublicationYear"], #PublicationYear { grid-column: 1 / 4; }
label[for="Author"], #Author, label[for="Publisher"], #Publisher,
label[for="BookID"], #BookID { grid-column: 4 / 7; }
label[for="BookTitle"], label[for="Author"] { grid-row: 3; }
#BookTitle, #Author { grid-row: 4; }
label[for="Category"], label[for="Publisher"] { grid-row: 5; }
#Category, #Publisher { grid-row: 6; }
label[for="PublicationYear"], label[for="BookID"] { grid-row: 7; }
#PublicationYear, #BookID { grid-row: 8; }

/* Ba cột */
label[for="ShelfLocation"], #ShelfLocation { grid-column: 1 / 3; }
label[for="TotalQuantity"], #TotalQuantity { grid-column: 3 / 5; }
label[for="Status"], #Status { grid-column: 5 / 7; }
label[for="ShelfLocation"], label[for="TotalQuantity"], label[for="Status"] { grid-row: 10; }
#ShelfLocation, #TotalQuantity, #Status { grid-row: 11; }

/* Phần chân */
.line { margin: 20px -24px 0; border-top: 1px solid #e3e9e7; }
.note, .cancel, .add { align-self: center; margin: 16px 0; }
.note { grid-column: 1 / 4; font-size: 11px; }
.cancel, .add { padding: 11px 0; border: 1px solid #d8e0dd; border-radius: 8px; background: #fff; font-weight: 600; cursor: pointer; }
.cancel { grid-column: 4 / 5; }
.add { grid-column: 5 / 7; background: #1b5e4b; border-color: #1b5e4b; color: #fff; }
    </style>
    <form action="" method="POST">
        <div class="head">
            <div class="icon">✏️</div>
            <small>BOOK MANAGEMENT</small>
            <h1>Edit Book</h1>
            <span>Update the details for book.</span>
            <button type="reset" class="close">✕</button>
        </div>
        <p>Book Information</p>
        <label for="BookTitle">Book Title <b>*</b></label>
        <input type="text" id="BookTitle" name="BookName" value="<?= htmlspecialchars((string) ($book['BookName'] ?? '')) ?>" required>
        <label for="Author">Author <b>*</b></label>
        <input type="text" id="Author" name="Author" value="<?= htmlspecialchars((string) ($book['Author'] ?? '')) ?>" required>
        <label for="Category">Category <b>*</b></label>
        <select id="Category" name="CategoryID" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int) $c['CategoryID'] ?>" <?= $c['CategoryID'] == $book['CategoryID'] ? 'selected' : '' ?>><?= htmlspecialchars($c['NameCategory']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="Publisher">Publisher</label>
        <input type="text" id="Publisher" name="Publisher" value="<?= htmlspecialchars((string) ($book['Publisher'] ?? '')) ?>">
        <label for="PublicationYear">Publication Year</label>
        <input type="number" id="PublicationYear" name="PublicationYear" value="<?= htmlspecialchars((string) ($book['PublicationYear'] ?? '')) ?>">
        <label for="BookID">Book ID <b>*</b></label>
        <input type="text" id="BookID" value="<?= $code ?>" readonly>
        <h2>Inventory &amp; Circulation</h2>
        <label for="ShelfLocation">Shelf Location <b>*</b></label>
        <input type="text" id="ShelfLocation" name="ShelfLocation" value="<?= htmlspecialchars((string) ($book['ShelfLocation'] ?? '')) ?>" required>
        <label for="TotalQuantity">Total Copies <b>*</b></label>
        <input type="number" id="TotalQuantity" name="TotalQuantity" min="0" value="<?= htmlspecialchars((string) ($book['TotalQuantity'] ?? '')) ?>" required>
        <label for="Status">Status <b>*</b></label>
        <select name="Status" id="Status" required>
            <option value="">Select Status</option>
            <?php foreach (['In Circulation', 'Low Stock', 'Paused'] as $st): ?>
                <option <?= ($book['Status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
        </select>
        <div class="line"></div>
        <span class="note">* Required fields</span>
        <button type="reset" class="cancel">Cancel</button>
        <button type="submit" class="add">✓ Save Changes</button>
    </form>
</body>
</html>
