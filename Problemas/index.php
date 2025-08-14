<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Formularios de problemas</title>
    <style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

body {
    font-family: 'Roboto', sans-serif;
    background-color: #2c3e50;
    color: #ecf0f1;
    margin: 0;
    padding: 20px;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    width: 100%;
    max-width: 1200px;
    background-color: #34495e;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

header {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 40px;
}

header h2 {
    font-size: 2.5em;
    font-weight: 700;
    color: #ffffff;
    margin: 0;
}

nav {
    width: 100%;
    background-color: #2c3e50;
    border-radius: 8px;
    padding: 10px;
}

nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 15px;
}

nav ul li a {
    text-decoration: none;
    color: #ecf0f1;
    background-color: #3498db;
    padding: 12px 20px;
    border-radius: 5px;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: block;
    white-space: nowrap;
}

nav ul li a:hover {
    background-color: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

@media (max-width: 768px) {
    body {
        padding: 10px;
    }
    .container {
        padding: 20px;
    }
    header h2 {
        font-size: 1.8em;
    }
    nav ul {
        justify-content: flex-start;
    }
    nav ul li a {
        padding: 10px 15px;
    }
}

@media (max-width: 480px) {
    nav ul {
        flex-direction: column;
        align-items: center;
    }
}
    </style>
</head>
<body>
    <header>
        <h2>Formulários de problemas</h2>
        <nav>
            <ul>
                <li><a href="p1.php">Problema 1</a></li>
                <li><a href="p2.php">Problema 2</a></li>
                <li><a href="p3.php">Problema 3</a></li>
                <li><a href="p4.php">Problema 4</a></li>
                <li><a href="p5.php">Problema 5</a></li>
                <li><a href="p6.php">Problema 6</a></li>
                <li><a href="p7.php">Problema 7</a></li>
                <li><a href="p8.php">Problema 8</a></li>
                <li><a href="p9.php">Problema 9</a></li>
                <li><a href="p10.php">Problema 10</a></li>
                <li><a href="p11.php">Problema 11</a></li>
                <li><a href="p12.php">Problema 12</a></li>
                <li><a href="p13.php">Problema 13</a></li>
                <li><a href="p14.php">Problema 14</a></li>
                <li><a href="p15.php">Problema 15</a></li>
                <li><a href="p16.php">Problema 16</a></li>
                <li><a href="p17.php">Problema 17</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>