
//Dark and light mode toggle
const themeButton = document.getElementById('theme-button');

if (themeButton) {
  themeButton.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');

    if (document.body.classList.contains('dark-mode')) {
      themeButton. textContent = 'Light Mode';
    } else {
      themeButton.textContent = 'Dark Mode';
    }
  });
}

// Digital clock
function updateClock() {
  const clock= document.getElementById('clock');

  if (clock) {
    let time = new Date();
    clock.textContent = time.toLocaleTimeString();
  }
}

setInterval(updateClock, 1000);
updateClock(); 

//Time Based Greeting
let hour = new Date().getHours();
let greeting = "Good Evening";

if (hour < 12) {
  greeting = "Good Morning";
}
else if (hour < 18) {
  greeting = "Good Afternoon";
}

const greetingElement = document.getElementById('greeting');

if (greetingElement) {
  greetingElement.textContent = greeting + " Welcome to Commancheros!";
}

// Back to top button
const backToTopButton = document.getElementById('back-to-top');

if(backToTopButton){}
window.addEventListener('scroll', () => {
  if (window.scrollY > 200) {
    backToTopButton.style.display = 'block';
  } else {
    backToTopButton.style.display = 'none';
  }
})

backToTopButton.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
})

//Select an instrument
const instrument = document.querySelectorAll('instrument');

instrument.forEach(function(button) {
  button.addEventListener("click", function () {
    const instrumentInput = document.getElementById("Instrument");

    if (instrumentInput) {
      instrumentInput.value = button.dataset.instrument;
    }

    const joinSection = document.getElementById("join");

    if(joinSection) {
      joinSection.scrollIntoView({ behavior: "smooth" });
    }
  }
});

//Registration form validation
const form = document.getElementById('joinform');

if (form) {
  form.addEventListener('submit', function(event) {
    let age = Number(document.getElementById('age'). value);
    let message = document.getElementById('message');

    if (age <7 || age> 75) {
      event.preventDefault();
      message.textContent = "Please eneter a valid age between 7 and 75.";
    }else {
      message.textContent = "Thank you! Your registration has been submitted.";
    }
  }
)}
