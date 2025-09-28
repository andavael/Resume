<?php
$name = "Anthonina Dhapniella C. Vael";
$nickname = "Anda";
$title = "BSCS Student";
$university = "Batangas State University – TNEU, Alangilan Campus";
$description = "BS in Computer Science student skilled in web development, database management, programming, and networking. Active student leader with proven leadership experience at $university.";

$personalInfo = [
    "Date of Birth" => "March 5, 2005",
    "Place of Birth" => "Batangas City",
    "Civil Status" => "Single",
    "Citizenship" => "Filipino"
];

$education = [
    ["CENTEX Batangas", "Year Graduated: 2017"],
    ["Batangas State University - Integrated School Department", "Year Graduated: 2021"],
    ["Batangas State University - Integrated School Department", "Expected Year of Graduation: 2023"]
];

$leadership = [
    "College of Informatics and Computing Sciences Student Council" => [
        "Committee Member for Technical Affairs | A.Y. 2022 – 2025",
        "Co-Head for Live Production and Streaming | A.Y. 2025 – 2026"
    ],
    "Association of Committed Computer Science Students" => [
        "Organization Member | A.Y. 2023 – 2024",
        "Associate Director for Technical and Publicity | A.Y. 2024 – 2025",
        "Director for Technical Affairs | A.Y. 2025 – 2026"
    ],
    "Junior Philippine Computer Society" => [
        "Member | A.Y. 2023 – Present"
    ]
];

$interests = ["Programming", "UX and UI Design", "Digital Media Production", "Live Production and Streaming"];

$awards = [
    ["CICS Dean’s Lister", "1st to 2nd Year, 1st Semester – 2nd Semester", "2023 – 2025"],
    ["Mastering Programming and Data Analysis | Committee member", "", "October 1, 2024"],
    ["Technofusion 2025 Parke Pasiklaban, Cultural Competitions | Co-Head", "", "April 2025"],
    ["Technofusion 2025 Live Committee | Co-Head", "", "April 2025"],
    ["Technofusion 2025 Battle of the Bands Competition | Co-Head", "", "April 2025"],
    ["Technofusion 2025 InterCICSkwela | Committee Member", "", "April 2025"]
];

$projects = [
    ["FitSpace", "https://github.com/andavael/FitSpace"],
    ["Baraco", "https://github.com/ailadonayre/BARACO-Batangas-Railway-Corporation-"],
    ["Coralis", "https://github.com/andavael"]
];

$email = "andavael05@gmail.com";
$phone = "+63 9672954793";
$address = "Purok 7, Bolbok, Batangas City, Philippines";

// USING ECHO HTML FOR RAW FORMATTING
echo "<!DOCTYPE html>
<html lang='en'>
<head>
  <meta charset='UTF-8'>
  <title>{$nickname} - Resume</title>
  <link rel='stylesheet' href='style.css'>                                                
  <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap' rel='stylesheet'>
</head>
<body>

  <section class='header'>
    <div class='name-bubble'>
      <img src='assets/logo.png' alt='Logo' class='logo-icon'>
      {$nickname} Vael
    </div>
  </section>

  <section class='hero'>
    <div class='container'>
      <div class='hero-text'>
        <h2>Hello, I’m {$nickname}!</h2>
        <h3>{$name}</h3>
        <h1 class='highlight'>{$title}</h1>
        <p>{$description}</p>
        <div class='buttons'>
          <a href='#resume' class='btn'>Resume</a>
          <a href='#contact' class='btn'>Contact</a>
        </div>
      </div>

      <div class='hero-image'>
        <div class='circle-bg'></div>
        <div class='circle-small'></div>
        <div class='circle-smaller'></div>
        <img src='assets/Anda.png' alt='{$nickname} Vael'>
      </div>
    </div>
  </section>

  <section id='resume'>
    <div class='wrapper'>

      <header>
        <h1><span class='name-line'>" . strtoupper($name) . "</span></h1>
        <h3>Bachelor of Science in Computer Science Student</h3>
      </header>

      <div class='columns'>

        <div class='column-box'>
          <h2>PERSONAL INFO</h2>";
            foreach ($personalInfo as $key => $value) {
              echo "<p>$key: <span>$value</span></p>";
            }

          echo "<h2>EDUCATION</h2>";
            foreach ($education as $edu) {
              echo "<p><strong>{$edu[0]}</strong><br><em>{$edu[1]}</em></p>";
            }

          echo "<h2>LEADERSHIP AFFILIATIONS</h2>";
            foreach ($leadership as $org => $roles) {
              echo "<p><strong>$org</strong></p><ul>";
              foreach ($roles as $role) {
                echo "<li>$role</li>";
              }
              echo "</ul>";
            }
        echo "</div>

        <div class='column-box'>
          <h2>FIELD OF INTEREST</h2>
          <ul>";
            foreach ($interests as $interest) {
              echo "<li>$interest</li>";
            }
          echo "</ul>

          <h2>AWARDS AND RECOGNITION</h2>";
            foreach ($awards as $award) {
              echo "<p><strong>{$award[0]}</strong><br>{$award[1]} <br><em>{$award[2]}</em></p>";
            }

          echo "<h2>PROJECTS</h2>";
            foreach ($projects as $proj) {
              echo "<a href='{$proj[1]}' class='project-btn' target='_blank'>{$proj[0]}</a>";
            }
        echo "</div>
      </div>

      <a href='assets/Anda.pdf' class='download-btn' download>⬇ Download Resume</a>

      <footer id='contact'>
        <p><strong>" . strtoupper($name) . "</strong></p>
        <p>Email: {$email}</p>
        <p>Phone: {$phone}</p>
        <p>{$address}</p>
      </footer>
    </div>
  </section>

</body>
</html>";
?>
