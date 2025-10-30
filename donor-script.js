document.addEventListener("DOMContentLoaded", () => {
  const donorForm = document.getElementById("donorForm");
  const lastDonationDateInput = document.getElementById("lastDonationDate");
  const resultArea = document.getElementById("resultArea");
  const resultMessage = document.getElementById("resultMessage");

  donorForm.addEventListener("submit", (event) => {
    // Prevent the form from reloading the page
    event.preventDefault();

    const lastDonationDateString = lastDonationDateInput.value;

    // Check if a date was selected
    if (!lastDonationDateString) {
      resultMessage.textContent = "Please select your last donation date.";
      resultArea.style.display = "block";
      resultArea.style.borderColor = "red";
      return;
    }

    // --- The Health Calendar Logic ---
    const lastDonationDate = new Date(lastDonationDateString);

    // In India, the minimum deferral period for a male whole blood donor is 84 days (12 weeks).
    // We will add 84 days to the last donation date.
    const nextDonationDate = new Date(lastDonationDate);
    nextDonationDate.setDate(lastDonationDate.getDate() + 84);

    // Format the date into a readable string (e.g., "Tuesday, December 9, 2025")
    const options = {
      weekday: "long",
      year: "numeric",
      month: "long",
      day: "numeric",
    };
    const formattedDate = nextDonationDate.toLocaleDateString("en-IN", options);

    // Display the result to the donor
    resultMessage.innerHTML = `Based on your last donation, your next eligible date to save a life is on:</br><strong style="font-size: 1.2em; color: #2ecc71;">${formattedDate}</strong>`;
    resultArea.style.borderColor = "#2ecc71"; // Green border for success
    resultArea.style.display = "block";
  });
});
