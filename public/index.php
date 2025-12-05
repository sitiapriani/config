<?php
    // koneksi ke database
    include "../config/database.php";
    include "../functions/helpers.php";

    $emotions = query ("SELECT * FROM emotions");
?>  

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>My Feedback Form</title>

    <style>
       

        body {
        font-family: Arial, sans-serif;
        background: #f5f5f5;
        padding: 30px;
        display: flex;
        justify-content: center;
        }

        .form-box {
        background: white;
        width: 420px;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        h1 {
        margin: 0;
        text-align: center;
        color: #2c7a2c;
        font-size: 24px;
        }

        .title {
        text-align: center;
        color: #d12b2b;
        margin-bottom: 20px;
        margin-top: 10px;
        font-size: 16px;
        }

        ul {
        list-style: none;
        padding: 0;
        margin: 0 0 18px 0;
        }

        li {
        margin-bottom: 12px;
        font-size: 14px;
        font-weight: 600;
        }

        input[type="text"], 
        input[type="password"], 
        textarea,
        select {
        width: 95%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-top: 6px;
        font-size: 14px;
        }

        input:focus, textarea:focus, select:focus {
        border-color: #4a90e2;
        outline: none;
        }

        .submit {
        width: 100%;
        padding: 10px;
        background: #4caf50;
        border: none;
        border-radius: 6px;
        color: white;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
        }

        .submit:hover {
        background: #449d48;
        }

        .group {
        margin-left: 15px;
        font-weight: normal;
        }

    </style>
</head>


<body>
    <div class="form-box">

        <h1>My Feedback Form</h1>
        <div class="title">Kirimkan feedback mu untuk akuu!!</div>

        <form action="process.php" method="POST" enctype="multipart/form-data">

    

        <ul>
            <li>Name :
                <input type="text" name="name">
            </li>

            <li>Email :
                <input type="email" name="email">
            </li>

            <li>Password :
                <input type="password" name="password">
            </li>

            <li>Hobby :
                <input type="text" name="hobby">
                
            </li>
        </ul>

                <ul>
            <li>Please check all the emotions that apply to you :</li>
            <ul class="group">
                <?php foreach ($emotions as $emotion) : ?>
                <li>
                    <input type="checkbox" name="emotions[]" 
                        value="<?php echo $emotion['id']; ?>"> 
                        <?php echo $emotion['emotion_name']; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </ul>

        <p>How satisfied were you with our service :</p>

        <div class="radio-item">
            <input type="radio" name="satisfaction" value="Very Satisfied">
            <label>Very Satisfied</label>
        </div>

        <div class="radio-item">
            <input type="radio" name="satisfaction" value="Satisfied">
            <label>Satisfied</label>
        </div>

        <div class="radio-item">
            <input type="radio" name="satisfaction" value="Didn't Care">
            <label>Didn't Care</label>
        </div>

        <div class="radio-item">
            <input type="radio" name="satisfaction" value="Dissatisfied">
            <label>Dissatisfied</label>
        </div>

        <div class="radio-item">
            <input type="radio" name="satisfaction" value="Very Dissatisfied">
            <label>Very Dissatisfied</label>
        </div>

        <ul>
        <li>Further Comments :
            <textarea rows="4" cols="50" name="comments" placeholder="Comments"></textarea>
        </li>
        </ul>

            <li class="bio-row">
                <label>Bio photo :</label><input type="file" name="photo">
            </li>

            <li class="location-row">
                Location visited :
                <select name="location">
                    <option value="">Select location</option>
                    <option value="jakarta">Jakarta</option>
                    <option value="bandung">Bandung</option>
                    <option value="bali">Bali</option>
                    <option value="surabaya">Surabaya</option>
                </select>
            </li>

            <li>
                <button class="submit">Kirim</button>
            </li>
        </ul>

    </form>

</div>

</body>
</html>