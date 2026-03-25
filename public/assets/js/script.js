 AOS.init();
function togglePassword(fieldId, el){
  const input = document.getElementById(fieldId);
  const icon = el.querySelector("i");

  if(input.type === "password"){
    input.type = "text";
    icon.classList.remove("fa-eye");
    icon.classList.add("fa-eye-slash");
  } else {
    input.type = "password";
    icon.classList.remove("fa-eye-slash");
    icon.classList.add("fa-eye");
  }
  }
   document.addEventListener("DOMContentLoaded", function () {

    const steps = document.querySelectorAll(".step-card");

    function animateSteps() {
        steps.forEach((step, index) => {

            // Reset animation
            step.classList.remove("animate-left", "animate-right");
            void step.offsetWidth; // reflow to restart animation

            if (index % 2 === 0) {
                step.classList.add("animate-left");
            } else {
                step.classList.add("animate-right");
            }
          });
    }

    // First run
    animateSteps();

    // Loop every 5 seconds
    setInterval(animateSteps, 5000);
  });

 fetch("/assets/json/state-city.json")
  .then(response => response.json())
  .then(data => {

    const stateSelect = document.getElementById("state");
    const citySelect = document.getElementById("city");

    console.log(data);
    // Load States
    for (let state in data) {
      let option = document.createElement("option");
      option.value = state;
      option.textContent = state;
      stateSelect.appendChild(option);
    }

    // When state changes
    stateSelect.addEventListener("change", function () {
      citySelect.innerHTML = ""; // clear cities

      let cities = data[this.value];

      cities.forEach(city => {
        let option = document.createElement("option");
        option.value = city;
        option.textContent = city;
        citySelect.appendChild(option);
      });
    });

  });

  var myModal = new bootstrap.Modal(document.getElementById('exampleModal'), {
      backdrop: 'static',
      keyboard: false
  });


