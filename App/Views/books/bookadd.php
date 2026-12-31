<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Book</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f7f6;
            padding: 20px;
            color: #263f35;
        }

        .form-container {
            max-width: 850px;
            margin: auto;
            background: white;
            border: 1px solid #dce7e0;
            border-radius: 18px;
            overflow: hidden;
        }

        /* HEADER */
        .head {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 24px 28px;
            border-bottom: 3px dotted #b8d8c9;
            position: relative;
        }

        .icon {
            width: 46px;
            height: 46px;
            background: #e7f1eb;
            border-radius: 12px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 22px;
        }

        .head-content small {
            color: #27694f;
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 12px;
        }

        .head-content h1 {
            font-size: 27px;
            margin: 5px 0;
            color: #203b31;
        }

        .head-content span {
            color: #858d88;
            font-size: 14px;
        }

        .close {
            position: absolute;
            right: 28px;
            top: 25px;
            width: 38px;
            height: 38px;
            border: none;
            border-radius: 10px;
            background: #f3f7f4;
            color: #27694f;
            font-size: 20px;
            cursor: pointer;
        }

        /* FORM CONTENT */
        .content {
            padding: 24px 28px;
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        /* TWO COLUMNS */
        .book-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px 16px;
        }

        /* THREE COLUMNS */
        .inventory-grid {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #30483e;
        }

        .field label b {
            color: #a84f4f;
        }

        .field input,
        .field select {
            width: 100%;
            height: 44px;
            padding: 0 12px;
            border: 1px solid #dce4df;
            border-radius: 10px;
            background: white;
            font-size: 14px;
            color: #53615a;
            outline: none;
        }

        .field input:focus,
        .field select:focus {
            border-color: #267456;
            box-shadow: 0 0 0 2px #e7f1eb;
        }

        .field input::placeholder {
            color: #939b96;
        }

        /* INVENTORY SECTION */
        .inventory {
            border-top: 1px solid #e1e7e3;
            margin-top: 16px;
            padding-top: 18px;
        }

        .inventory .section-title {
            margin-bottom: 18px;
        }

        /* FOOTER */
        .footer {
            min-height: 72px;
            padding: 12px 28px;
            border-top: 3px dotted #b8d8c9;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .note {
            color: #a65b5b;
            font-size: 13px;
        }

        .buttons {
            display: flex;
            gap: 10px;
        }

        .cancel,
        .add {
            height: 43px;
            padding: 0 17px;
            border-radius: 10px;
            font-size: 14px;
            cursor: pointer;
        }

        .cancel {
            background: white;
            border: 1px solid #dce4df;
            color: #28694f;
        }

        .add {
            background: #176b50;
            border: 1px solid #176b50;
            color: white;
            font-weight: bold;
        }

        .add:hover {
            background: #10543e;
        }

        .cancel:hover {
            background: #f2f7f3;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }

            .book-grid,
            .inventory-grid {
                grid-template-columns: 1fr;
            }

            .head {
                padding: 20px;
            }

            .head-content h1 {
                font-size: 23px;
            }

            .footer {
                flex-wrap: wrap;
                gap: 10px;
            }
        }
    </style>
       
</head>

<body>

<form action="/Library-Management-System---ANA/core/router.php?action=book-add" method="POST" class="form-container" enctype="multipart/form-data">

    <div class="head">
        <div class="icon">▤</div>
        <div class="head-content">
            <small>BOOK MANAGEMENT</small>
            <h1>Add Book</h1>
            <span>Add a new title and set its copy count.</span>
        </div>
        <button type="reset" class="close">×</button>
    </div>

    <div class="content">
    <?php if (isset($_GET['success'])): ?>
    <p class="message">✓ Added book successfully!</p>
    <script>history.replaceState(null, '', 'router.php?action=book-add');</script>
    <?php endif; ?>

        <h3 class="section-title">Book Information</h3>

        <div class="book-grid">
            <div class="field">
                <label for="BookTitle">Book Title <b>*</b></label>
                <input type="text" id="BookTitle" name="BookName" placeholder="Enter Book Title" maxlength="100" required>
            </div>
            <div class="field">
                <label for="Author">Author <b>*</b></label>
                <input type="text" id="Author" name="Author" placeholder="Enter Author Name" maxlength="50" required>
            </div>
            <div class="field">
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
            </div>
            <div class="field">
                <label for="Publisher">Publisher</label>
                <input type="text" id="Publisher" name="Publisher" placeholder="Enter Publisher" maxlength="100">
            </div>
            <div class="field">
                <label for="PublicationYear">Publication Year</label>
                <input type="number" id="PublicationYear" name="PublicationYear" placeholder="e.g., 2024">
            </div>
            <div class="field">
                <label for="ISBN">ISBN <b>*</b></label>
                <input type="text" id="ISBN" name="ISBN" placeholder="Enter ISBN" maxlength="13" required>
            </div>
            <div class="field">
                <label for="TotalQuantity">Total Quantity <b>*</b></label>
                <input type="number" id="TotalQuantity" name="TotalQuantity" placeholder="Enter Total Quantity" min="0" required>
            </div>
            <div class="field">
                <label for="img">Image</label>
                <input type="file" id="img" name="img" accept="image/*">
            </div>
            <button type="reset" class="close">×</button>
        </div>

        <!-- BOOK INFORMATION -->
        <div class="content">
        <?php if (isset($_GET['success'])): ?>
        <p class="message">✓ Added book successfully!</p>
        <script>history.replaceState(null, '', 'router.php?action=book-add');</script>
        <?php endif; ?>

            <h3 class="section-title">Book Information</h3>

            <div class="book-grid">
                <div class="field">
                    <label for="BookTitle">Book Title <b>*</b></label>
                    <input type="text" id="BookTitle" name="BookName" placeholder="Enter Book Title" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="Author">Author <b>*</b></label>
                    <input type="text" id="Author" name="Author" placeholder="Enter Author Name" maxlength="50" required>
                </div>
                <div class="field">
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
                </div>
                <div class="field">
                    <label for="Publisher">Publisher</label>
                    <input type="text" id="Publisher" name="Publisher" placeholder="Enter Publisher" maxlength="100">
                </div>
                <div class="field">
                    <label for="PublicationYear">Publication Year</label>
                    <input type="number" id="PublicationYear" name="PublicationYear" placeholder="e.g., 2024">
                </div>
                <div class="field">
                    <label for="ISBN">ISBN <b>*</b></label>
                    <input type="text" id="ISBN" name="ISBN" placeholder="Enter ISBN" maxlength="13" required>
                </div>
                <div class="field">
                    <label for="TotalQuantity">Total Quantity <b>*</b></label>
                    <input type="number" id="TotalQuantity" name="TotalQuantity" placeholder="Enter Total Quantity" min="0" required>
                </div>
                <div class="field">
                    <label for="img">Image</label>
                    <input type="file" id="img" name="img" accept="image/*">
                </div>
            </div>
                


        </div>

    <div class="footer">
        <span class="note">* Required fields</span>
        <div class="buttons">
            <button type="reset" class="cancel">Cancel</button>
            <button type="submit" class="add">＋ Add Book</button>
        </div>

    </form>

</body>
</html>
