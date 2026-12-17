
<?php

require_once 'functions.php';

//associative array
$featuredCourses = [

    [
        "title" => "Piano for beginners",
        "description" => "Find your way around the keys and read simple sheet music.",
        "image" => "musicNvdo/piano.jpg",
        "alt" => "Piano keyboard",
        "audio" => "musicNvdo/piano.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Guitar basics",
        "description" => "Learn chords, strumming patterns and your first songs.",
        "image" => "musicNvdo/guitar.jpg",
        "alt" => "Guitar",
        "audio" => "musicNvdo/guitarTut.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Vocal training",
        "description" => "Build breath control, pitch accuracy and confidence.",
        "image" => "musicNvdo/vocals.jpg",
        "alt" => "Singer practising vocal techniques",
        "audio" => "musicNvdo/vocals.mp3",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Music theory",
        "description" => "Understand scales, rhythm and how songs fit together.",
        "image" => "musicNvdo/musicsheet.jpg",
        "alt" => "Musical notes written on sheet music",
        "audio" => "musicNvdo/musictheory.mp3",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ],

    [
        "title" => "Drums",
        "description" => "Learn the fundamentals of drumming and develop your timing and coordination.",
        "image" => "musicNvdo/drums.jpg",
        "alt" => "Drum set",
        "audio" => "musicNvdo/drums.mp3",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "7 weeks"
        ]
    ],

    [
        "title" => "Synth",
        "description" => "Explore electronic music by learning synthesizer basics.",
        "image" => "musicNvdo/synth.jpg",
        "alt" => "Electronic synthesizer keyboard",
        "audio" => "musicNvdo/synth.mp3",
        "category" => [
            "Level" => "Advanced",
            "Length" => "8 weeks"
        ]
    ]

];

//reusable functions

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Learn Music Online</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<nav>
  <div class="wrap">
    <a class="logo" href="#top">Muse</a>
    <ul>
      <li><a href="#courses">Courses</a></li>
      <li><a href="#about">About</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
  </div>
</nav>

<div class="wrap layout" id="top">

  <main>

    <section class="welcome" id="about">
      <h1>Learn music at your own pace</h1>
      <p>Welcome to Muse. Whether you are picking up an instrument for the first time or sharpening skills you already have, our lessons walk you through each step with clear videos and audio you can play along to. Choose a course below and start practising today.</p>
    </section>

    <!-- featured courses section -->

    <section id="courses">
      <h2>Courses</h2>

      <div class="grid">

        <?php foreach ($featuredCourses as $course): ?>

          <article class="course">

            <h3><?= htmlspecialchars($course["title"]) ?></h3>

            <img
              src="<?= htmlspecialchars($course["image"]) ?>"
              alt="<?= htmlspecialchars($course["alt"]) ?>"
            >

            <p><?= htmlspecialchars($course["description"]) ?></p>

            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>

            <?php if (!empty($course["audio"])): ?>
              <audio controls preload="none">
                <source src="<?= htmlspecialchars($course["audio"]) ?>" type="audio/mpeg">
                Your browser does not support the audio element.
              </audio>
            <?php endif; ?>

          </article>

        <?php endforeach; ?>

      </div>
    </section>


<!-- yo chai beginner courses-->

    <section id="beginner-courses">

      <h2>Beginner Courses</h2>

      <div class="grid">

        <?php foreach ($beginnerCourses as $course): ?>

          <article class="course">

            <h3><?= htmlspecialchars($course["title"]) ?></h3>

            <img
              src="<?= htmlspecialchars($course["image"]) ?>"
              alt="<?= htmlspecialchars($course["alt"]) ?>"
            >

            <p><?= htmlspecialchars($course["description"]) ?></p>

            <span><?= htmlspecialchars($course["category"]["Level"]) ?></span>

          </article>

        <?php endforeach; ?>

      </div>

    </section>


    <!--array map -->

    <section id="course-summary">

      <h2>Courses at a Glance</h2>

      <ul>

        <?php foreach ($courseSummaries as $summary): ?>

          <li><?= htmlspecialchars($summary) ?></li>

        <?php endforeach; ?>

      </ul>

    </section>


    <!--array reduce -->

    <section id="study-time">

      <h2>Total Study Time</h2>

      <p>Total study time: <?= $totalWeeks ?> weeks</p>

    </section>


    <section id="video">
      <h2>Watch a sample lesson</h2>
      <video controls preload="metadata">
        <source src="musicNvdo/video.mp4" type="video/mp4">
        Your browser does not support the video tag.
      </video>
    </section>


    <section id="contact">
      <h2>Contact us</h2>
      <p>Phone Number: 9822494085</p>
      <p>Email: muse@gmail.com</p>
    </section>

  </main>


  <aside class="sidebar" aria-label="Music facts">
    <h2>Music fact of the day</h2>

    <ul class="facts">
      <li>Western music uses 12 different notes, repeated across octaves.</li>
      <li>Listening to music you enjoy releases dopamine in the brain.</li>
      <li>A guitar usually has 6 strings, tuned E A D G B E from lowest to highest.</li>
      <li>Learning an instrument is linked to better memory and focus.</li>
      <li>The word "music" comes from the Greek "mousike", meaning the art of the Muses.</li>
      <li>A violin is made of about 70 separate pieces of wood.</li>
      <li>Most pop songs are written in 4/4 time, with four beats to the bar.</li>
      <li>Beethoven kept composing after he lost most of his hearing.</li>
      <li>The human ear can hear sounds from about 20 Hz to 20,000 Hz.</li>
      <li>Concert pitch is usually set so that the A above middle C is 440 Hz.</li>
    </ul>

  </aside>

</div>


<footer>
  <div class="wrap">&copy; 2026 Muse Music Academy. All rights reserved.</div>
</footer>

</body>
</html>
