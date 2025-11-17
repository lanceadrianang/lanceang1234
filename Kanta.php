<?php
$title = "Supermarket Flowers"; 
$artist = "Ed Sheeran";          
$mood = "joyful";  

$verseCount = 2;    
$repeatChorus = 2;  

$nouns = ["flowers", "windowsill", "cup", "photo album", "memories", "life", "cards", "animals", "ginger beer", "dad", "mum", "tear", "pillows", "beds", "chairs", "nightgowns", "world", "wings", "God"]; 

$verbs = ["took", "threw", "packed,made", "fluffed", "stacked", "folded","wiped", "cry", "fall,sing", "spread"];

$verse1 = "I took the supermarket flowers from the windowsill
I threw the day-old tea from the cup
Packed up the photo album Matthew had made
Memories of a life that's been loved
Took the get-well-soon cards and stuffed animals
Poured the old ginger beer down the sink
Dad always told me, Don't you cry when you're down
But, Mum, there's a tear every time that I blink";

$preChorus1 = "Oh, I'm in pieces, it's tearing me up, but I know
A heart that's broke is a heart that's been loved";

$chorus = "So I'll sing Hallelujah
You were an angel in the shape of my mum
When I fell down, you'd be there holding me up
Spread your wings as you go
When God takes you back
He'll say, Hallelujah, you're home";

$verse2 = "I fluffed the pillows, made the beds, stacked the chairs up
Folded your nightgowns neatly in a case
John says he'd drive then put his hand on my cheek
And wiped a tear from the side of my face";

$preChorus2 = "And I hope that I see the world as you did 'cause I know
A life with love is a life that's been lived";

$bridge = "(Ooh)
(Ooh)
(Ooh)
(Ooh)";

$finalChorus = "Hallelujah
You were an angel in the shape of my mum
You got to see the person I have become
Spread your wings and I know
That when God took you back
He said, Hallelujah, you're home";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?> - <?php echo $artist; ?></title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom, #f0f8ff, #e6e6fa);
            color: #333;
            margin: 0;
            padding: 20px;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #b22222;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        h2 {
            text-align: center;
            color: #555;
            font-size: 1.2em;
            margin-bottom: 20px;
        }
        .section {
            margin-bottom: 30px;
        }
        .verse {
             text-align: center;
            background: #fffacd;
            padding: 15px;
            border-radius: 5px;
        }
        .pre-chorus {
             text-align: center;
            background: #ffe4e1;
            padding: 15px;
            border-radius: 5px;
            font-style: italic;
        }
        .chorus {
             text-align: center;
            background: #e0ffff;
            padding: 15px;
            border-radius: 5px;
            font-weight: bold;
            color: #b22222;
        }
        .bridge {
            text-align: center;
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            font-size: 1.2em;
        }
        p {
            margin: 0;
            white-space: pre-line;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $title; ?></h1>
        <h2>Artist: <?php echo $artist; ?> | Mood: <?php echo $mood; ?></h2>

        <div class="section verse">
            <p>verse1:<?php echo $verse1; ?></p>
        </div>

        <div class="section pre-chorus">
            <p>preChorus1:<?php echo $preChorus1; ?></p>
        </div>

        <div class="section chorus">
            <p>chorus:<?php echo $chorus; ?></p>
        </div>

        <div class="section verse">
            <p>verse2:<?php echo $verse2; ?></p>
        </div>

        <div class="section pre-chorus">
            <p>preChorus2:<?php echo $preChorus2; ?></p>
        </div>

        <div class="section chorus">
            <p>chorus:<?php echo $chorus; ?></p>
        </div>

        <div class="section bridge">
            <p>bridge:<?php echo $bridge; ?></p>
        </div>

        <div class="section chorus">
            <p>finalChorus:<?php echo $finalChorus; ?></p>
        </div>
    </div>
</body>
</html>
