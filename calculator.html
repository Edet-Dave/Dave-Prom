<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>CASIO fx-991ES PLUS Replica</title>
<style>
  body {
    background: #222;
    font-family: 'Consolas', monospace;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  #calculator {
    background: #333;
    border-radius: 12px;
    padding: 20px;
    width: 380px;
    box-shadow: 0 0 15px #0f0;
  }
  #display {
    background: #111;
    color: #0f0;
    font-size: 28px;
    text-align: right;
    padding: 15px 20px;
    border-radius: 8px;
    margin-bottom: 10px;
    height: 50px;
    overflow-x: auto;
    font-weight: bold;
  }
  .buttons {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    gap: 10px;
  }
  button {
    background: #444;
    border: none;
    border-radius: 6px;
    color: #0f0;
    font-size: 18px;
    padding: 15px 0;
    cursor: pointer;
    transition: background 0.3s;
    box-shadow: 0 2px 0 #0a0 inset;
  }
  button:hover {
    background: #555;
  }
  button:active {
    background: #0f0;
    color: #000;
    box-shadow: none;
  }
  .func-btn {
    color: #ff0;
  }
  .equal-btn {
    background: #0f0;
    color: #000;
    grid-column: span 2;
  }
  #mode-btn {
    background: #06f;
    color: #fff;
  }
  /* Add animations for button press */
  button:active {
    transform: scale(0.95);
  }
</style>
</head>
<body>
<div id="calculator">
  <div id="display">0</div>
  <div class="buttons">
    <!-- Row 1 -->
    <button class="func-btn" data-value="mode" id="mode-btn">MODE</button>
    <button class="func-btn" data-value="shift">SHIFT</button>
    <button class="func-btn" data-value="alpha">ALPHA</button>
    <button class="func-btn" data-value="on">ON</button>
    <button class="func-btn" data-value="del">DEL</button>
    <button class="func-btn" data-value="ac">AC</button>
    
    <!-- Row 2 -->
    <button data-value="7">7</button>
    <button data-value="8">8</button>
    <button data-value="9">9</button>
    <button class="func-btn" data-value="÷">÷</button>
    <button class="func-btn" data-value="(">(</button>
    <button class="func-btn" data-value=")">)</button>

    <!-- Row 3 -->
    <button data-value="4">4</button>
    <button data-value="5">5</button>
    <button data-value="6">6</button>
    <button class="func-btn" data-value="×">×</button>
    <button class="func-btn" data-value="^">x^y</button>
    <button class="func-btn" data-value="sqrt">√</button>

    <!-- Row 4 -->
    <button data-value="1">1</button>
    <button data-value="2">2</button>
    <button data-value="3">3</button>
    <button class="func-btn" data-value="-">-</button>
    <button class="func-btn" data-value="log">log</button>
    <button class="func-btn" data-value="ln">ln</button>

    <!-- Row 5 -->
    <button data-value="0">0</button>
    <button data-value=".">.</button>
    <button class="func-btn" data-value="+/-">+/-</button>
    <button class="func-btn" data-value="+">+</button>
    <button class="equal-btn" data-value="=">=</button>
  </div>
</div>

<script>
  const display = document.getElementById('display');
  let currentInput = '0';
  let isResultShown = false;

  function updateDisplay() {
    display.textContent = currentInput;
  }

  function calculateExpression(expr) {
    // Replace fx-991ES symbols with JS equivalents
    expr = expr.replace(/÷/g, '/')
               .replace(/×/g, '*')
               .replace(/√/g, 'Math.sqrt')
               .replace(/log/g, 'Math.log10')
               .replace(/ln/g, 'Math.log')
               .replace(/\^/g, '**');
    try {
      let result = eval(expr);
      if (result === undefined) return '0';
      return result.toString();
    } catch {
      return 'Error';
    }
  }

  document.querySelectorAll('button').forEach(button => {
    button.addEventListener('click', () => {
      const val = button.getAttribute('data-value');
      
      if (val === 'ac') {
        currentInput = '0';
        isResultShown = false;
      } else if (val === 'del') {
        if (isResultShown) {
          currentInput = '0';
          isResultShown = false;
        } else {
          currentInput = currentInput.slice(0, -1) || '0';
        }
      } else if (val === '=') {
        currentInput = calculateExpression(currentInput);
        isResultShown = true;
      } else if (val === '+/-') {
        if (currentInput.startsWith('-')) {
          currentInput = currentInput.slice(1);
        } else {
          currentInput = '-' + currentInput;
        }
      } else if (val === 'mode') {
        alert('Mode button pressed! (Feature coming soon)');
      } else {
        if (isResultShown) {
          if ("0123456789.".includes(val)) {
            currentInput = val;
          } else {
            currentInput += val;
          }
          isResultShown = false;
        } else {
          if (currentInput === '0' && "0123456789".includes(val)) {
            currentInput = val;
          } else {
            currentInput += val;
          }
        }
      }
      updateDisplay();
    });
  });

  updateDisplay();
</script>
