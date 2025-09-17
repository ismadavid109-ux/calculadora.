let display = document.getElementById("display");
let hiddenDisplay = document.getElementById("hiddenDisplay");
let num2Input = document.getElementById("num2");
let operacionInput = document.getElementById("operacion");

let currentInput = "";
let firstNumber = null;
let operation = null;

function addChar(char) {
  currentInput += char;
  display.querySelector(".result").textContent = currentInput;
}

function setOperacion(op) {
  if (currentInput === "") return;
  firstNumber = parseFloat(currentInput);
  hiddenDisplay.value = firstNumber;
  currentInput = "";
  operation = op;
  operacionInput.value = op;
}

function clearDisplay() {
  currentInput = "";
  firstNumber = null;
  operation = null;
  display.querySelector(".result").textContent = "";
  hiddenDisplay.value = "";
  num2Input.value = "";
  operacionInput.value = "";
}

document.querySelector("form").addEventListener("submit", function () {
  if (firstNumber !== null && currentInput !== "") {
    num2Input.value = parseFloat(currentInput);
  }
});
