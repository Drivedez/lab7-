<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Опитування: Улюблена музика</title>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Опитування: Улюблена музика</h2>

<form id="surveyForm">
    <label>Ваше ім’я:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Жанр музики:</label><br>
    <select name="genre">
        <option>Поп</option>
        <option>Реп</option>
        <option>Рок</option>
        <option>Класична</option>
        <option>Інше</option>
    </select><br><br>

    <label>Годин на день:</label><br>
    <input type="number" name="hours"><br><br>

    <label>Улюблений виконавець:</label><br>
    <input type="text" name="artist"><br><br>

    <button type="submit">Надіслати</button>
</form>

<div id="result"></div>

<script>
$("#surveyForm").submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "submit.php",
        type: "POST",
        data: $(this).serialize(),
        success: function(response){
            $("#result").html(response);
        }
    });
});
</script>

</body>
</html>