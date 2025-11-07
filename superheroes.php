<?php

$superheroes = [
  [
    "id" => 1,
    "name" => "Steve Rogers",
    "alias" => "Captain America",
    "biography" => "Recipient of the Super-Soldier serum, World War II hero Steve Rogers fights for American ideals as one of the world's mightiest heroes and the leader of the Avengers.",
  ],
  [
    "id" => 2,
    "name" => "Tony Stark",
    "alias" => "Ironman",
    "biography" => "Genius. Billionaire. Playboy. Philanthropist. Tony Stark's armor gives him superhuman strength and durability, flight, and a myriad of weapons.",
  ],
  [
    "id" => 3,
    "name" => "Peter Parker",
    "alias" => "Spiderman",
    "biography" => "Bitten by a radioactive spider, Peter Parker’s arachnid abilities give him amazing powers he uses to help others, while juggling the everyday challenges of his personal life.",
  ],
  [
    "id" => 4,
    "name" => "Carol Danvers",
    "alias" => "Captain Marvel",
    "biography" => "Carol Danvers becomes one of the universe's most powerful heroes when Earth is caught in the middle of a galactic war between two alien races.",
  ],
  [
    "id" => 5,
    "name" => "Natasha Romanoff",
    "alias" => "Black Widow",
    "biography" => "A former KGB spy, Natasha Romanoff, also known as Black Widow, defected to the United States and became a key member of the Avengers.",
  ],
  [
    "id" => 6,
    "name" => "Bruce Banner",
    "alias" => "Hulk",
    "biography" => "Dr. Bruce Banner lives a life caught between the soft-spoken scientist he's always been and the uncontrollable green monster powered by his rage.",
  ],
  [
    "id" => 7,
    "name" => "Clint Barton",
    "alias" => "Hawkeye",
    "biography" => "A master archer and marksman, Clint Barton, also known as Hawkeye, is a former S.H.I.E.L.D. agent and a founding member of the Avengers.",
  ],
  [
    "id" => 8,
    "name" => "T'Challa",
    "alias" => "Black Panther",
    "biography" => "T'Challa is the king of Wakanda, a technologically advanced African nation, and the protector of his people as the Black Panther.",
  ],
  [
    "id" => 9,
    "name" => "Thor Odinson",
    "alias" => "Thor",
    "biography" => "The Asgardian God of Thunder, Thor wields the mighty hammer Mjölnir and fights to protect Earth and his home realm of Asgard.",
  ],
  [
    "id" => 10,
    "name" => "Wanda Maximoff",
    "alias" => "Scarlett Witch",
    "biography" => "Wanda Maximoff, also known as the Scarlet Witch, possesses powerful magic and telekinetic abilities, making her one of the most formidable Avengers.",
  ],
];


// Get the 'query' parameter from the URL, if it exists
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Sanitize the input to prevent XSS. We treat it as plain text.
$sanitized_query = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');

$found_hero = null;

if (empty($sanitized_query)) {
    // If the query is empty, return the full list of aliases
    echo "<ul>";
    foreach ($superheroes as $hero) {
        echo "<li>" . htmlspecialchars($hero['alias'], ENT_QUOTES, 'UTF-8') . "</li>";
    }
    echo "</ul>";
} else {
    // If the query is not empty, search for a matching hero
    foreach ($superheroes as $hero) {
        // Check if the query matches the alias or the name (case-insensitive)
        if (
            strcasecmp($hero['alias'], $sanitized_query) == 0 ||
            strcasecmp($hero['name'], $sanitized_query) == 0
        ) {
            $found_hero = $hero;
            break;
        }
    }

    if ($found_hero) {
        // If a hero is found, display their details
        echo "<h3>" . htmlspecialchars(strtoupper($found_hero['alias']), ENT_QUOTES, 'UTF-8') . "</h3>";
        echo "<h4>A.K.A " . htmlspecialchars(strtoupper($found_hero['name']), ENT_QUOTES, 'UTF-8') . "</h4>";
        echo "<p>" . htmlspecialchars($found_hero['biography'], ENT_QUOTES, 'UTF-8') . "</p>";
    } else {
        // If no hero is found, display the "not found" message
        echo "<p class='not-found'>SUPERHERO NOT FOUND</p>";
    }
}

?>