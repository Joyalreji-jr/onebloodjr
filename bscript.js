document.addEventListener("DOMContentLoaded", function () {
  // 🧠 NEW "SMART" DATA STRUCTURE
  // We now have a nested structure that can hold contact numbers at the state, district, or city level.
  const emergencyData = {
    // National default contact number
    nationalContact: "112",

    // State-level data
    kerala: {
      districts: {
        kottayam: {
          // District-level default contact for Kottayam
          contact: "+91-481-2562201",
          cities: [
            { name: "Pala", contact: "+91-4822-212345" }, // ✨ Pala-specific number
            { name: "Kottayam Town", contact: "+91-481-2583181" },
            { name: "Changanassery" }, // This will use the Kottayam district number
            { name: "Vaikom" }, // This will also use the Kottayam district number
          ],
        },
        ernakulam: {
          contact: "+91-484-2394141",
          cities: [
            { name: "Kochi" },
            { name: "Aluva" },
            { name: "Angamaly", contact: "+91-484-2452345" }, // Angamaly-specific number
          ],
        },
      },
    },
    tamil_nadu: {
      // State-level default contact for all of Tamil Nadu
      contact: "108",
      districts: {
        chennai: {
          cities: [
            { name: "Chennai City" }, // Will use the Tamil Nadu state number '108'
            { name: "Tambaram" }, // Will also use '108'
          ],
        },
        coimbatore: {
          // District-level contact for Coimbatore
          contact: "+91-422-2212000",
          cities: [
            { name: "Coimbatore City" }, // Will use the Coimbatore district number
            { name: "Pollachi" }, // Will also use the district number
          ],
        },
      },
    },
    // Add other states here following the same structure
  };

  const stateSelect = document.getElementById("state");
  const districtSelect = document.getElementById("district");
  const citySelect = document.getElementById("city");

  // --- LOGIC FOR STATE -> DISTRICT DROPDOWN (Updated for new structure) ---
  stateSelect.addEventListener("change", function () {
    const selectedState = stateSelect.value;
    districtSelect.innerHTML =
      '<option value="" disabled selected>-- Select a district --</option>';
    citySelect.innerHTML =
      '<option value="" disabled selected>-- Select a district first --</option>';

    if (selectedState && emergencyData[selectedState]) {
      const districts = Object.keys(emergencyData[selectedState].districts);
      districts.forEach(function (districtKey) {
        const option = document.createElement("option");
        option.value = districtKey;
        option.textContent =
          districtKey.charAt(0).toUpperCase() + districtKey.slice(1);
        districtSelect.appendChild(option);
      });
    }
  });

  // --- LOGIC FOR DISTRICT -> CITY DROPDOWN (Updated for new structure) ---
  districtSelect.addEventListener("change", function () {
    const selectedState = stateSelect.value;
    const selectedDistrict = districtSelect.value;
    citySelect.innerHTML =
      '<option value="" disabled selected>-- Select a city --</option>';

    if (
      selectedState &&
      selectedDistrict &&
      emergencyData[selectedState].districts[selectedDistrict]
    ) {
      const cities =
        emergencyData[selectedState].districts[selectedDistrict].cities;
      cities.forEach(function (cityObject) {
        const option = document.createElement("option");
        option.value = cityObject.name.toLowerCase().replace(/ /g, "-");
        option.textContent = cityObject.name;
        citySelect.appendChild(option);
      });
    }
  });

  // --- UPDATED: LOGIC FOR FORM SUBMISSION WITH LOCATION-SPECIFIC CONTACTS ---
  const emergencyForm = document.getElementById("emergencyForm");
  const resultsContainer = document.getElementById("results");

  emergencyForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const serviceType =
      document.getElementById("service-type").selectedOptions[0].text;
    const stateKey = stateSelect.value;
    const districtKey = districtSelect.value;
    const cityValue = citySelect.value;

    const stateText = stateSelect.selectedOptions[0].text;
    const districtText = districtSelect.selectedOptions[0].text;
    const cityText = citySelect.selectedOptions[0].text;

    if (!stateKey || !districtKey || !cityValue) {
      resultsContainer.innerHTML = `<h3>Request Incomplete</h3><p style="color: #e74c3c;">Please select a State, District, and City.</p>`;
      return;
    }

    // --- Find the Right Contact Number (Fallback Logic) ---
    let contactNumber = emergencyData.nationalContact; // Start with the national default

    const stateData = emergencyData[stateKey];
    if (stateData && stateData.contact) {
      contactNumber = stateData.contact; // Found a state-level number
    }

    const districtData = stateData?.districts?.[districtKey];
    if (districtData && districtData.contact) {
      contactNumber = districtData.contact; // Found a district-level number (more specific)
    }

    const cityData = districtData?.cities?.find(
      (c) => c.name.toLowerCase().replace(/ /g, "-") === cityValue
    );
    if (cityData && cityData.contact) {
      contactNumber = cityData.contact; // Found a city-level number (most specific!)
    }

    // --- Display the Final Message ---
    resultsContainer.innerHTML = `
            <h3>Request Submitted Successfully! ✅</h3>
            <p>
                Your request for an <strong>${serviceType}</strong> in 
                <strong>${cityText}, ${districtText}, ${stateText}</strong> 
                has been received.
            </p>
            <p>For immediate assistance in your specific area, please call:</p>
            <div style="font-size: 1.8em; font-weight: bold; color: #e74c3c; margin-top: 10px; letter-spacing: 1px;">
                📞 ${contactNumber}
            </div>
        `;
  });
});
