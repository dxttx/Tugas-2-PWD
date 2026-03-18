<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGV – Dashboard</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>

    <?php
    $username = $_POST['username'];
    $password = $_POST['password'];

    $rillusn = "Dattaa";
    $rillpw = "anjaaay";

    if ($username == $rillusn and $password == $rillpw) {
    } else {
        echo "<h2 class='tengah' style='color: white;'>Username atau password salah!</h2>";
        exit;
    }
    ?>

    <div class="header">
        <h2>Welcome <?php echo $username ?> to CGV</h2>
    </div>

    <div class="grid">
        <div class="cardDshbrd">
            <img src="https://image.tmdb.org/t/p/w500/7WsyChQLEftFiDOVTGkv3hFpyyt.jpg" class="poster">
            <div class="deskripsi">
                <h3>Avengers: Infinity War</h3>
                <h6>Action | 2h 48m</h6>
                <p>Earth’s mightiest heroes must come together to stop Thanos from collecting all the Infinity Stones.</p>
                <a href="https://www.google.com/search?q=Avengers+Infinity+War" target="_blank"> Search on Google</a>
             </div>
             <div class="harga">
                <h2>40k</h2>
            </div>
        </div>
        <div class="cardDshbrd">
            <img src="https://www.themoviedb.org/t/p/w1280/p96dm7sCMn4VYAStA6siNz30G1r.jpg" class="poster">
            <div class="deskripsi">
                <h3>The Matrix</h3>
                <h6>Sci-Fi | 2h 16m</h6>
                <p>A hacker discovers the shocking nature of his reality and his role in the war against its controllers.</p>
                <a href="https://www.google.com/search?q=The+Matrix" target="_blank"> Search on Google</a>
            </div>
                <div class="harga">
                 <h2>40k</h2>
                </div>
        </div>
        <div class="cardDshbrd">
            <img src="https://www.themoviedb.org/t/p/w1280/xlaY2zyzMfkhk0HSC5VUwzoZPU1.jpg" class="poster">
            <div class="deskripsi">
                <h3>Inception</h3>
                <h6>Thriller | 2h 28m</h6>
                <p>A thief who steals secrets through dream-sharing technology is tasked with planting an idea into a CEO’s mind.</p>
                <a href="https://www.google.com/search?q=Inception" target="_blank"> Search on Google</a>
            </div>
             <div class="harga">
                <h2>40k</h2>
            </div>
        </div>
        <div class="cardDshbrd">
            <img src="https://www.themoviedb.org/t/p/w1280/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg" class="poster">
            <div class="deskripsi">
                <h3>Parasite</h3>
                <h6>Drama | 2h 12m</h6>
                <p>Class divisions lead to unexpected consequences when a poor family infiltrates a wealthy household.</p>
                <a href="https://www.google.com/search?q=Parasite" target="_blank"> Search on Google</a>
            </div>
             <div class="harga">
                <h2>45k</h2>
            </div>
        </div>
        <div class="cardDshbrd">
            <img src="https://www.themoviedb.org/t/p/w1280/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg" class="poster">
            <div class="deskripsi">
                <h3>Interstellar</h3>
                <h6>Adventure | 2h 49m</h6>
                <p>A team of astronauts travels through a wormhole searching for a new home for humanity as Earth dies.</p>
                <a href="https://www.google.com/search?q=Interstellar" target="_blank"> Search on Google</a>
             </div>
             <div class="harga">
                <h2>45k</h2>
            </div>
        </div>
        <div class="cardDshbrd">
            <img src="https://www.themoviedb.org/t/p/w1280/39wmItIWsg5sZMyRUHLkWBcuVCM.jpg" class="poster">
            <div class="deskripsi">
                <h3>Spirited Away</h3>
                <h6>Animation | 2h 5m</h6>
                <p>A girl becomes trapped in a mysterious, supernatural bathhouse while moving to the suburbs with her parents.</p>
                <a href="https://www.google.com/search?q=Spirited+Away" target="_blank"> Search on Google</a>
             </div>
             <div class="harga">
                <h2>45k</h2>
            </div>
        </div>
        <form action="pesan.php">
            <button type="submit" class="Btn">Order Now!</button>
        </form>
    </div>
</body>
</html>