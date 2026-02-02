function greetUser() {
    const now = new Date();
    const hours = now.getHours();
    const greeting = hours < 12 ? "Good Morning" : "Good Afternoon";
    document.getElementById("greeting").innerText = greeting;
}

function appendNumber(number) {

    if (number === '=') {
        calculate();
        return;
    }
    const display = document.getElementById("display");
    const inputBox = document.getElementById("inputBox");
    display.innerText += number;
    inputBox.value += number;
}

function calculate() {
    const display = document.getElementById("display");
    const inputBox = document.getElementById("inputBox");

    try {
        display.innerText = eval(display.innerText);
        inputBox.value = display.innerText;
    } catch {
        display.innerText = "Error";
    }
}

function clearDisplay() {
    document.getElementById("display").innerText = "";
    document.getElementById("inputBox").value = "";
}

function convertToCelsius() {
    const display = document.getElementById("display");
    const fahrenheit = parseFloat(display.innerText);
    const celsius = (5 / 9) * (fahrenheit - 32);
    display.innerText = celsius.toFixed(2);
}

function convertToFahrenheit() {
    const display = document.getElementById("display");
    const celsius = parseFloat(display.innerText);
    const fahrenheit = (celsius * 9 / 5) + 32;
    display.innerText = fahrenheit.toFixed(2);
}

function updateDisplay() {
    const inputBox = document.getElementById("inputBox");
    const display = document.getElementById("display");
    display.innerText = inputBox.value;
}

function validateInput(event) {
    const char = String.fromCharCode(event.which);


    if (char === '=' || event.which == 13) {
        event.preventDefault();
        calculate();

        return;
    }
//	/* +\-/* */
    if (!/[0-9]/.test(char)) {
        event.preventDefault();
        document.getElementById("inputBox").value = "0";
    }
}

