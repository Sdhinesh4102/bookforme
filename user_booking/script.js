// Function to automatically move to the next input field
function moveToNext(currentInput, nextId) {
  if (currentInput.value.length >= currentInput.maxLength) {
      if (nextId) {
          document.getElementById(nextId).focus();
      }
  }
}

// Function to limit the length of Expiry Date fields and move focus
function limitLength(input, maxLength, nextId) {
  if (input.value.length >= maxLength) {
      if (nextId) {
          document.getElementById(nextId).focus();
      }
  }
}

// Function to validate CVC input
function validateCVC() {
  const cvcInput = document.getElementById('cvc');
  const cvcValue = cvcInput.value;
  const cvcError = document.getElementById('cvc_error');

  // Remove existing error messages
  if (cvcError) {
      cvcError.remove();
  }

  // Basic validation for CVC length
  if (cvcValue.length > 3) {
      cvcInput.value = cvcValue.slice(0, 3);
  }

  // Add validation message if CVC is invalid
  if (cvcValue.length > 0 && cvcValue.length < 3) {
      const errorSpan = document.createElement('span');
      errorSpan.id = 'cvc_error';
      errorSpan.textContent = 'CVC must be 3 digits long.';
      errorSpan.style.color = 'red';
      cvcInput.parentNode.appendChild(errorSpan);
  }
}

// Function to toggle visibility of CVC
function toggleCVC() {
  const cvcInput = document.getElementById('cvc');
  const cvcToggler = document.getElementById('cvc_toggler');

  if (cvcInput.type === 'password') {
      cvcInput.type = 'text';
      cvcToggler.classList.remove('ai-eye-open');
      cvcToggler.classList.add('ai-eye-closed');
  } else {
      cvcInput.type = 'password';
      cvcToggler.classList.remove('ai-eye-closed');
      cvcToggler.classList.add('ai-eye-open');
  }
}

// Function to update the timer and disable the submit button when it hits 0
// Function to update the timer and disable the submit button when it hits 0
function updateTimer() {
  const timerElement = document.querySelector('.timer');
  const submitButton = document.querySelector('button[type="submit"]');
  let time = 5 * 60; // Set timer for 5 minutes (in seconds)

  function decrementTimer() {
      if (time <= 0) {
          submitButton.disabled = true;
          timerElement.textContent = '00:00';
          return;
      }

      const minutes = Math.floor(time / 60);
      const seconds = time % 60;
      timerElement.innerHTML = `<span>${String(minutes).padStart(2, '0')}</span>:<span>${String(seconds).padStart(2, '0')}</span>`;

      time--;
      setTimeout(decrementTimer, 1000);
  }

  decrementTimer();
}


// Event listener for CVC toggle button
document.getElementById('cvc_toggler').addEventListener('click', toggleCVC);

// Attach event listeners to Expiry Date fields
document.getElementById('mm').addEventListener('input', function() {
  limitLength(this, 2, 'yy');
});
document.getElementById('yy').addEventListener('input', function() {
  limitLength(this, 2, '');
});

// Initialize the timer
updateTimer();
