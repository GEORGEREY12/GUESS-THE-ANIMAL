<?php


class Animal {
    public $name;
    public $hint;
    

    public function __construct($name, $hint) {
        $this->name = strtolower($name);
        $this->hint = $hint;
    }
}


class Game {
    private $animals = [];
    private $maxLives = 5;
    private $maxRounds = 10;

    public function __construct() {
       
        $this->animals = [
            
            new Animal("Elephant", "I am the largest land animal and have a long trunk."),
            new Animal("Giraffe", "I have a very long neck and eat leaves from tall trees."),
            new Animal("Lion", "I am known as the 'King of the Jungle' and I roar."),
            new Animal("Penguin", "I live in cold places, can't fly, but I am an excellent swimmer."),
            new Animal("Dolphin", "I am a marine mammal, very intelligent, and often jump out of the water."),
            new Animal("Snake", "I have no legs, and some of my kind are venomous."),
            
            new Animal("Tiger", "I am a large cat with black stripes and I live in Asia."),
            new Animal("Kangaroo", "I am a marsupial from Australia and I use my powerful legs to hop."),
            new Animal("Owl", "I am a nocturnal bird of prey with excellent night vision."),
            new Animal("Cheetah", "I am the fastest land animal."),
            new Animal("Bear", "I hibernate in the winter and love to eat salmon and honey."),
            new Animal("Octopus", "I have eight arms, three hearts, and can squirt ink."),
            new Animal("Zebra", "I am a horse-like animal with black and white stripes."),
            new Animal("Rhinoceros", "I am a large herbivore known for the horn on my snout."),
        ];
    }

    public function initializeSession() {
       
        if (!isset($_SESSION['game_initialized'])) {
            $_SESSION['lives'] = $this->maxLives;
            $_SESSION['score'] = 0;
            $_SESSION['round'] = 1;
            $_SESSION['used_animals'] = []; 
            $_SESSION['game_over'] = false;
            $this->selectNewAnimal();
            $_SESSION['game_initialized'] = true;
        }
    }

    public function selectNewAnimal() {
        if ($_SESSION['round'] > $this->maxRounds || $_SESSION['lives'] <= 0) {
            $_SESSION['game_over'] = true;
            return;
        }

        $available_animals = array_filter($this->animals, function($animal) {
            return !in_array($animal->name, $_SESSION['used_animals']);
        });

        if (empty($available_animals)) {
             
             $_SESSION['game_over'] = true;
             return;
        }

        
        $randomIndex = array_rand($available_animals);
        $currentAnimal = $available_animals[$randomIndex];

        $_SESSION['current_animal'] = $currentAnimal->name;
        $_SESSION['current_hint'] = $currentAnimal->hint;
        $_SESSION['message'] = "Guess the next animal!";
    }

    public function checkAnswer($playerGuess) {
        if ($_SESSION['game_over']) return;

        $correctAnswer = $_SESSION['current_animal'];
        $normalizedGuess = strtolower(trim($playerGuess));

        if ($normalizedGuess === $correctAnswer) {
            $_SESSION['score'] += 10;
            $_SESSION['message'] = "CORRECT! It was *" . ucfirst($correctAnswer) . "*! +10 Points.";
            $_SESSION['round']++;
            $_SESSION['used_animals'][] = $correctAnswer;
        } else {
            $_SESSION['lives']--;
            $_SESSION['message'] = "WRONG! The correct answer was *" . ucfirst($correctAnswer) . "*.";
        }

        if ($_SESSION['lives'] <= 0) {
            $_SESSION['game_over'] = true;
        } else if ($_SESSION['round'] <= $this->maxRounds) {
            $this->selectNewAnimal(); 
        } else {
            $_SESSION['game_over'] = true;
        }
    }

    public function resetGame() {
        session_unset();
        session_destroy();
        session_start(); 
        $this->initializeSession(); 
    }
}


session_start();

$game = new Game();

// Handle player input
if (isset($_POST['start_game'])) {
    $game->resetGame();
} elseif (isset($_POST['player_answer'])) {
    $game->checkAnswer($_POST['player_answer']);
}


$game->initializeSession();


$lives = $_SESSION['lives'] ?? 5;
$score = $_SESSION['score'] ?? 0;
$hint = $_SESSION['current_hint'] ?? "Click Start Game to begin!";
$message = $_SESSION['message'] ?? "Welcome! Click Start Game.";
$gameOver = $_SESSION['game_over'] ?? false;
$round = $_SESSION['round'] ?? 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guess The Animal Quiz</title>
    <style>
        
        body {
            background-color: #434845ff; 
            font-family: 'Courier New', Courier, monospace;
            color: #ffffff; 
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .game-container {
            border: 5px solid #ffffff;
            padding: 20px 40px;
            text-align: center;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.5);
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 5px;
            border-bottom: 2px solid white;
            padding-bottom: 10px;
        }
        .welcome-text, .hint-text {
            font-size: 1.1em;
            margin: 15px 0;
        }
        .input-box {
            border: 3px solid #ffffff;
            padding: 10px;
            border-radius: 25px;
            margin-bottom: 20px;
        }
        input[type="text"] {
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.2em;
            padding: 8px;
            border: none;
            background: none;
            color: #ffffff;
            width: 100%;
            text-align: center;
            outline: none; 
        }
        input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .enter-button {
            border: 3px solid #ffffff;
            padding: 10px 30px;
            border-radius: 25px;
            background-color: transparent;
            color: #ffffff;
            font-family: 'Courier New', Courier, monospace;
            font-size: 1.2em;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .enter-button:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
        .stats-bar {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
            font-size: 1.2em;
        }
        .message {
            min-height: 20px;
            margin: 10px 0;
            font-weight: bold;
            color: #ffcc00; 
        }
    </style>
</head>
<body>

<div class="game-container">
    <h1>GUESS THE ANIMAL</h1>
    
    <p class="welcome-text">WELCOME! ROUND: <?php echo $round; ?></p>
    
    <div class="message"><?php echo $message; ?></div>

    <?php if ($gameOver): ?>
        <h2>--- GAME OVER ---</h2>
        <p>Your Final Score: <?php echo $score; ?></p>
        <p>Thanks for playing!</p>
        <form method="POST" action="">
            <button type="submit" name="start_game" class="enter-button">START NEW GAME</button>
        </form>
    <?php else: ?>
        <form method="POST" action="">
            <p class="hint-text">HINT: <?php echo $hint; ?></p>
            
            <div class="input-box">
                <input type="text" name="player_answer" placeholder="ENTER YOUR ANSWER" required autofocus>
            </div>
            
            <button type="submit" class="enter-button">ENTER</button>
        </form>
    <?php endif; ?>

    <div class="stats-bar">
        <p>LIVES: <?php echo $lives; ?>/5</p>
        <p>SCORE: <?php echo $score; ?></p>
    </div>
</div>

</body>
</html>