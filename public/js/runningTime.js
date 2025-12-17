// === Running Time Counter ===
let seconds = 1, minutes = 25, hours = 1;

function updateRunningTime() {
  seconds++;
  if (seconds >= 60) {
    seconds = 0;
    minutes++;
    if (minutes >= 60) {
      minutes = 0;
      hours++;
    }
  }

  const timeString = 
    `${hours.toString().padStart(2, '0')}:` +
    `${minutes.toString().padStart(2, '0')}:` +
    `${seconds.toString().padStart(2, '0')}`;

  document.getElementById("runningTime").textContent = timeString;
}

setInterval(updateRunningTime, 1000);
