<section class="section" id="admission">
<div class="form-container">
<div class="form-wrapper">
  <!-- ======== CHECK APPLICATION STATUS ======== -->
<section id="check-status">
  <div class="section-header">Check Application Status</div>
  <div class="status-checker">
    <p>Enter your full name below to check your application status:</p>

    <div class="status-form">
      <input type="text" id="statusName" placeholder="Enter your full name" />
      <button type="button" id="checkStatusBtn">Check Status</button>
    </div>

    <div id="statusResult" class="status-result"></div>
  </div>

  <style>
    .section-header { text-align: center; font-size: 1.8rem; font-weight: 700; margin-bottom: 20px; color: #2e7d32; }
    .status-checker { background: #f9f9f9; padding: 25px; border-radius: 12px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
    .status-checker p { text-align: center; margin-bottom: 15px; font-size: 1rem; color: #444; }
    .status-form { display: flex; gap: 10px; justify-content: center; margin-top: 15px; flex-wrap: wrap; }
    .status-form input { flex: 1; max-width: 400px; border: 2px solid #ccc; border-radius: 8px; padding: 12px; font-size: 16px; }
    .status-form button { background: linear-gradient(135deg, #388e3c 0%, #2e7d32 100%); color: white; font-weight: bold; border: none; border-radius: 8px; padding: 12px 20px; cursor: pointer; transition: 0.2s; }
    .status-form button:hover { opacity: 0.9; }
    .status-result { text-align: center; margin-top: 20px; font-size: 1.1rem; font-weight: 600; }
    .status-pending { color: orange; }
    .status-approved { color: green; }
    .status-rejected { color: red; }
  </style>

  <script>
    document.getElementById('checkStatusBtn').addEventListener('click', function() {
      const inputName = document.getElementById('statusName').value.trim().toLowerCase();

      // Get all submitted applications from localStorage
      const applications = JSON.parse(localStorage.getItem('applications') || '[]');

      // Find all matching applications (partial match)
      const matches = applications.filter(app => app.name.toLowerCase().includes(inputName));

      const statusResult = document.getElementById('statusResult');
      if (matches.length > 0) {
        statusResult.innerHTML = matches.map(app => {
          let statusClass = '';
          if (app.status.toLowerCase() === 'pending') statusClass = 'status-pending';
          else if (app.status.toLowerCase() === 'approved') statusClass = 'status-approved';
          else if (app.status.toLowerCase() === 'rejected') statusClass = 'status-rejected';
          return `Status for <strong>${app.name}</strong>: <span class="${statusClass}">${app.status}</span>`;
        }).join('<br>');
      } else {
        statusResult.innerHTML = `No record found for "<strong>${document.getElementById('statusName').value}</strong>".`;
      }
    });
  </script>
</section>
<style>
:root {
  --green1: #006400;
  --green2: #388e3c;
  --soft-green: #e8f5e8;
}
body {
  font-family: "Segoe UI", Arial, sans-serif;
  background: #f4f6f5;
  margin: 0;
  padding: 40px 10px;
}
.form-wrapper {
  max-width: 1000px;
  margin: auto;
  background: #fff;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}
h1 {
  text-align: center;
  font-size: 2.2rem;
  color: #1a1a1a;
  margin-bottom: 8px;
}
p.subtitle {
  text-align: center;
  color: #555;
  margin-bottom: 30px;
}
.section-header {
  background: linear-gradient(135deg, var(--green1), var(--green2));
  color: #fff;
  padding: 14px 18px;
  font-weight: 700;
  border-radius: 8px;
  margin: 30px 0 20px;
}
label {
  font-weight: 600;
  display: block;
  margin-bottom: 6px;
  color: #333;
}
input, select {
  width: 100%;
  padding: 10px 12px;
  border: 2px solid #ddd;
  border-radius: 8px;
  font-size: 15px;
}
input:focus, select:focus {
  border-color: var(--green1);
  outline: none;
  box-shadow: 0 0 0 3px rgba(0,100,0,0.1);
}
.grid {
  display: grid;
  gap: 18px;
}
.grid-4 { grid-template-columns: repeat(4, 1fr); }
.grid-3 { grid-template-columns: repeat(3, 1fr); }
.grid-2 { grid-template-columns: repeat(2, 1fr); }
@media (max-width: 800px) {
  .grid-4, .grid-3 { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 560px) {
  .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
}
.button-group {
  display: flex;
  justify-content: center;
  gap: 14px;
  margin-top: 30px;
}
button {
  border: none;
  background: linear-gradient(135deg, var(--green2), var(--green1));
  color: white;
  padding: 14px 28px;
  font-size: 16px;
  border-radius: 25px;
  font-weight: 700;
  cursor: pointer;
}
button:hover { opacity: 0.9; }
.reset-btn {
  background: linear-gradient(135deg, #757575, #616161);
}
.success-popup {
  display: none;
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  justify-content: center;
  align-items: center;
  z-index: 9999;
}
.success-box {
  background: #fff;
  border-radius: 12px;
  padding: 40px 50px;
  text-align: center;
  box-shadow: 0 6px 20px rgba(0,0,0,0.2);
  animation: pop 0.3s ease;
}
@keyframes pop {
  0% { transform: scale(0.8); opacity: 0; }
  100% { transform: scale(1); opacity: 1; }
}
.success-check {
  font-size: 70px;
  color: var(--green2);
  animation: bounce 0.6s ease;
}
@keyframes bounce {
  0% { transform: scale(0); }
  60% { transform: scale(1.2); }
  100% { transform: scale(1); }
}
</style>
</head>
<body>
<div class="form-wrapper">
  <h1>Admission Application</h1>
  <p class="subtitle">Please fill out the form completely to apply for admission.</p>

  <form id="admissionForm">
    <!-- A. Grade Level and School Information -->
    <div class="section-header">A. GRADE LEVEL AND SCHOOL INFORMATION</div>
    <div class="grid grid-4">
      <div>
        <label>School Year *</label>
        <input type="text" name="schoolYear" value="2024-2025" readonly>
      </div>
      <div>
        <label>LRN (if any)</label>
        <input type="text" name="lrn">
      </div>
      <div>
        <label>Returning (Balik-Aral)</label>
        <select name="returning">
          <option>No</option>
          <option>Yes</option>
        </select>
      </div>
      <div>
        <label>Grade Level to Enroll *</label>
        <input type="text" name="gradeLevel" placeholder="e.g., Grade 11" required>
      </div>
    </div>

    <div class="grid grid-4">
      <div>
        <label>Last Grade Level Completed</label>
        <input type="text" name="lastGrade">
      </div>
      <div>
        <label>Last School Year Completed</label>
        <input type="text" name="lastSY">
      </div>
      <div>
        <label>Last School Attended</label>
        <input type="text" name="lastSchool">
      </div>
      <div>
        <label>School Type</label>
        <select name="schoolType">
          <option>PUBLIC</option>
          <option>PRIVATE</option>
        </select>
      </div>
    </div>
    <div class="grid grid-2">
  <div>
    <label>Strand *</label>
    <select name="strand" required>
      <option value="">Select Strand</option>
      <option value="TVL CP NC II">TVL CP NC II</option>
      <option value="TVL CSS NC II">TVL CSS NC II</option>
      <option value="TVL FBS NC II">TVL FBS NC II</option>
      <option value="TVL EPAS NC II">TVL EPAS NC II</option>
      <option value="GAS">GAS</option>
      <option value="HUMMS">HUMMS</option>
      <option value="ABM">ABM</option>
    </select>
  </div>
</div>


    <div class="grid grid-3">
      <div>
        <label>School to Enroll In</label>
        <input type="text" name="schoolName" value="Data Base Technology College, Inc." readonly>
      </div>
      <div>
        <label>School ID</label>
        <input type="text" name="schoolID" value="114581" readonly>
      </div>
      <div>
        <label>School Address</label>
        <input type="text" name="schoolAddress" value="Roxas Street, Gubat, Sorsogon 4710, Philippines" readonly>
      </div>
    </div>

    <!-- B. Student Information -->
    <div class="section-header">B. STUDENT INFORMATION</div>
    <div class="grid grid-4">
      <div>
        <label>PSA Birth Certificate No.</label>
        <input type="text" name="psaNo">
      </div>
      <div>
        <label>LRN (Learner Ref. No.)</label>
        <input type="text" name="studentLRN">
      </div>
      <div>
        <label>Upload Student Photo</label>
        <input type="file" accept="image/*" name="photo">
      </div>
    </div>

    <div class="grid grid-4">
      <div>
        <label>Last Name *</label>
        <input type="text" id="lastName" name="lastName" required>
      </div>
      <div>
        <label>First Name *</label>
        <input type="text" id="firstName" name="firstName" required>
      </div>
      <div>
        <label>Middle Name</label>
        <input type="text" id="middleName" name="middleName">
      </div>
      <div>
        <label>Suffix</label>
        <input type="text" id="suffix" name="suffix">
      </div>
    </div>

    <div class="grid grid-3">
      <div>
        <label>Birthday *</label>
        <input type="date" id="birthDate" name="birthDate" required>
      </div>
      <div>
        <label>Age</label>
        <input type="number" id="age" name="age" readonly>
      </div>
      <div>
        <label>Sex *</label>
        <select name="sex" required>
          <option value="">Select</option>
          <option>Male</option>
          <option>Female</option>
        </select>
      </div>
    </div>

    <div class="grid grid-2">
      <div>
        <label>Mother Tongue</label>
        <input type="text" name="motherTongue">
      </div>
      <div>
        <label>Religion</label>
        <input type="text" name="religion">
      </div>
    </div>

    <!-- C. Student Address -->
    <div class="section-header">C. STUDENT ADDRESS</div>
    <div class="grid grid-4">
      <div>
        <label>Province *</label>
        <select id="province" required>
          <option value="">Select Province</option>
        </select>
      </div>
      <div>
        <label>City / Municipality *</label>
        <select id="city" required>
          <option value="">Select City</option>
        </select>
      </div>
      <div>
        <label>Barangay *</label>
        <select id="barangay" required>
          <option value="">Select Barangay</option>
        </select>
      </div>
      <div>
        <label>House No. & Street *</label>
        <input type="text" id="address" required>
      </div>
    </div>
    <div>
      <label>Region *</label>
      <select id="region" required>
        <option value="">Select Region</option>
        <option value="Region V - Bicol Region">Region V - Bicol Region</option>
        
      </select>
    </div>

    <!-- D. Parent / Guardian Information -->
    <div class="section-header">D. PARENT / GUARDIAN INFORMATION</div>
    <div class="grid grid-3">
      <div>
        <label>Father's Full Name</label>
        <input type="text" name="fatherName">
      </div>
      <div>
        <label>Mother's Full Name</label>
        <input type="text" name="motherName">
      </div>
      <div>
        <label>Guardian's Full Name</label>
        <input type="text" name="guardianName">
      </div>
    </div>

    <div class="grid grid-3">
      <div>
        <label>Father's Contact</label>
        <input type="tel" name="fatherContact">
      </div>
      <div>
        <label>Mother's Contact</label>
        <input type="tel" name="motherContact">
      </div>
      <div>
        <label>Guardian's Contact</label>
        <input type="tel" name="guardianContact">
      </div>
    </div>

    <!-- E. Required Documents -->
    <div class="section-header">E. REQUIRED DOCUMENTS</div>
    <div>
      <label>Upload Required Documents (Transcript, Birth Cert, ID) *</label>
      <input type="file" multiple required accept=".pdf,.jpg,.png,.doc,.docx">
    </div>

    <div class="button-group">
      <button type="submit">Submit Application</button>
      <button type="reset" class="reset-btn">Reset</button>
    </div>
  </form>
</div>

<!-- ✅ Success Popup -->
<div class="success-popup" id="successPopup">
  <div class="success-box">
    <div class="success-check">✅</div>
    <h2>Application Submitted Successfully!</h2>
    <p>Thank you for applying. Your information has been received.</p>
    <button onclick="closeSuccess()">OK</button>
  </div>
</div>

<script>
// ✅ Auto Compute Age
document.getElementById('birthDate').addEventListener('change', function() {
  const birthDate = new Date(this.value);
  const today = new Date();
  let age = today.getFullYear() - birthDate.getFullYear();
  const m = today.getMonth() - birthDate.getMonth();
  if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) age--;
  document.getElementById('age').value = age >= 0 ? age : '';
});

// ✅ Address Dropdown via PSGC API
const provinceEl = document.getElementById('province');
const cityEl = document.getElementById('city');
const brgyEl = document.getElementById('barangay');

function resetSelect(el, placeholder) {
  el.innerHTML = `<option value="">${placeholder}</option>`;
}

// Load Provinces
fetch('https://psgc.cloud/api/provinces')
  .then(res => res.json())
  .then(data => {
    data.sort((a,b)=>a.name.localeCompare(b.name)).forEach(p=>{
      const opt=document.createElement('option');
      opt.value=p.code; opt.textContent=p.name;
      provinceEl.appendChild(opt);
    });
  });

provinceEl.addEventListener('change', ()=>{
  const provCode=provinceEl.value;
  resetSelect(cityEl,'Select City');
  resetSelect(brgyEl,'Select Barangay');
  if(!provCode) return;
  fetch(`https://psgc.cloud/api/provinces/${provCode}/cities-municipalities`)
    .then(res=>res.json())
    .then(data=>{
      data.sort((a,b)=>a.name.localeCompare(b.name)).forEach(c=>{
        const opt=document.createElement('option');
        opt.value=c.code; opt.textContent=c.name;
        cityEl.appendChild(opt);
      });
    });
});

cityEl.addEventListener('change', ()=>{
  const cityCode=cityEl.value;
  resetSelect(brgyEl,'Select Barangay');
  if(!cityCode) return;
  fetch(`https://psgc.cloud/api/cities-municipalities/${cityCode}/barangays`)
    .then(res=>res.json())
    .then(data=>{
      data.sort((a,b)=>a.name.localeCompare(b.name)).forEach(b=>{
        const opt=document.createElement('option');
        opt.value=b.name; opt.textContent=b.name;
        brgyEl.appendChild(opt);
      });
    });
});

/// ✅ Real Form Submission with Database Save
document.getElementById('admissionForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const formData = new FormData(this);

  try {
    const res = await fetch('save_application.php', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();

    if (data.status === 'success') {
      document.getElementById('successPopup').style.display = 'flex';
      this.reset();
    } else {
      alert('❌ Failed to submit: ' + data.message);
    }
  } catch (err) {
    alert('Error submitting form: ' + err);
  }
});

function closeSuccess() {
  document.getElementById('successPopup').style.display = 'none';
}

</script>

</div></section>
<!-- REPLACE your old <section id="pre-enrollment"> ... </section> WITH THIS -->
<section id="pre-enrollment">
<div class="form-wrapper">
<h1>Pre-Enrollment Form</h1>
<p class="subtitle">Please fill out all the required fields to complete your pre-enrollment application.</p>
<form id="preEnrollmentForm">
<!-- Personal Information -->
<div class="section-header"> Personal Information</div>
<div class="grid grid-4">
<div>
<label for="lastName">Last Name *</label>
<input id="lastName" name="lastName" required="" type="text"/>
</div>
<div>
<label for="firstName">First Name *</label>
<input id="firstName" name="firstName" required="" type="text"/>
</div>s
<div>
<label for="middleName">Middle Name</label>
<input id="middleName" name="middleName" type="text"/>
</div>
<div>
<label for="suffix">Suffix</label>
<input id="suffix" name="suffix" type="text"/>
</div>
</div>
<div class="grid grid-3">
<div>
<label for="gender">Gender *</label>
<select id="gender" name="gender" required="">
<option value="">Select Gender</option>
<option>Male</option><option>Female</option><option>Prefer not to say</option>
</select>
</div>
<div>
<label for="birthDate">Birth Date *</label>
<input id="birthDate" name="birthDate" required="" type="date"/>
</div>
<div>
<label for="age">Age</label>
<input id="age" name="age" required type="number" placeholder="Enter your age"/>
</div>

</div>
<!-- Address Information -->
<div class="section-header"> Address Information</div>
<div class="grid grid-4">
<div>
<label for="province">Province *</label>
<select id="province" required="">
<option value="">Select Province</option>
</select>
</div>
<div>
<label for="city">City/Municipality *</label>
<select id="city" required="">
<option value="">Select Municipality</option>
</select>
</div>
<div>
<label for="barangay">Barangay *</label>
<select id="barangay" required="">
<option value="">Select Barangay</option>
</select>
</div>
<div>
<label for="address">Bldg./House No., Street *</label>
<input id="address" name="address" required="" type="text"/>
</div>
</div>
<div>
<label for="region">Region *</label>
<select id="region" name="region" required="">
<option value="">Select Region</option>
<option value="Region I - Ilocos Region">Region I - Ilocos Region</option>
<option value="Region II - Cagayan Valley">Region II - Cagayan Valley</option>
<option value="Region III - Central Luzon">Region III - Central Luzon</option>
<option value="Region IV-A - CALABARZON">Region IV-A - CALABARZON</option>
<option value="MIMAROPA Region">MIMAROPA Region</option>
<option value="Region V - Bicol Region">Region V - Bicol Region</option>
<option value="Region VI - Western Visayas">Region VI - Western Visayas</option>
<option value="Region VII - Central Visayas">Region VII - Central Visayas</option>
<option value="Region VIII - Eastern Visayas">Region VIII - Eastern Visayas</option>
<option value="Region IX - Zamboanga Peninsula">Region IX - Zamboanga Peninsula</option>
<option value="Region X - Northern Mindanao">Region X - Northern Mindanao</option>
<option value="Region XI - Davao Region">Region XI - Davao Region</option>
<option value="Region XII - SOCCSKSARGEN">Region XII - SOCCSKSARGEN</option>
<option value="Region XIII - Caraga">Region XIII - Caraga</option>
<option value="NCR - National Capital Region">NCR - National Capital Region</option>
<option value="CAR - Cordillera Administrative Region">CAR - Cordillera Administrative Region</option>
<option value="BARMM - Bangsamoro Autonomous Region in Muslim Mindanao">BARMM - Bangsamoro Autonomous Region in Muslim Mindanao</option>
</select>
</div>
<!-- Contact Information -->
<div class="section-header"> Contact Information</div>
<div class="grid grid-2">
<div>
<label for="email">Email *</label>
<input id="email" name="email" required="" type="email"/>
</div>
<div>
<label for="phone">Phone *</label>
<input id="phone" name="phone" required="" type="tel"/>
</div>
</div>
<!-- Educational Background -->
<div class="section-header"> Educational Background</div>
<div class="grid grid-2">
<div>
<label for="lastSchool">Last School Attended *</label>
<input id="lastSchool" name="lastSchool" required="" type="text"/>
</div>
<div>
<label for="yearAttended">Year Attended *</label>
<input id="yearAttended" name="yearAttended" placeholder="e.g., 2022-2024" required="" type="text"/>
</div>
</div>
<!-- Chosen Strand -->
<div class="section-header"> Chosen Strand</div>
<fieldset>
<legend>Select Your Preferred Program *</legend>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" required="" type="radio" value="TVL CP NC II"/> <span class="strand-title">TVL CP NC II</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="TVL CSS NC II"/> <span class="strand-title">TVL CSS NC II</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="TVL FBS NC II"/> <span class="strand-title">TVL FBS NC II</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="TVL EPAS NC II"/> <span class="strand-title">TVL EPAS NC II</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="GAS"/> <span class="strand-title">GAS</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="HUMSS"/> <span class="strand-title">HUMSS</span></label>
</div>
<div class="strand-option" onclick="selectStrand(this)">
<label><input name="strand" type="radio" value="ABM"/> <span class="strand-title">ABM</span></label>
</div>
</fieldset>
<!-- New File Upload Section -->
<div class="section-header"> Required Documents</div>
<div class="form-group">
<label for="preRequiredDocuments">Upload Required Documents (e.g., Transcript, Birth Certificate, ID) *</label>
<input accept=".pdf,.doc,.docx,.jpg,.png" id="preRequiredDocuments" multiple="" name="preRequiredDocuments" required="" type="file"/>
<small class="note">Accepted formats: PDF, Word, JPG, PNG. Max file size: 5MB per file.</small>
</div>
<div class="button-group">
<button type="submit"><i class="fas fa-paper-plane"></i> Submit</button>
<button class="reset-btn" type="reset"><i class="fas fa-undo"></i> Reset</button>
</div>
</form>
</div>
<style>
:root{--green1:#006400;--green2:#388e3c;}
.form-wrapper{max-width:900px;margin:auto;background:#fff;padding:40px;border-radius:20px;box-shadow:0 10px 30px rgba(0,0,0,.15);} 
.form-wrapper h1{text-align:center;color:#1a1a1a;margin-bottom:10px;font-size:2.2rem;font-weight:700;}
.subtitle{text-align:center;font-style:italic;margin-bottom:30px;color:#666;font-size:1.05rem;}
.section-header{background:linear-gradient(135deg,var(--green1) 0%,var(--green2) 100%);color:#fff;padding:14px 20px;margin:30px -40px 20px -40px;font-size:1.1rem;font-weight:600;display:flex;align-items:center;gap:10px;border-radius:12px;}
label{display:block;font-weight:600;margin:16px 0 8px;color:#333;}
input,select{width:100%;padding:12px 14px;border:2px solid #e0e0e0;border-radius:8px;font-size:16px;background:#fff;}
input:focus,select:focus{outline:none;border-color:var(--green1);box-shadow:0 0 0 3px rgba(0,100,0,.08);} 
.grid{display:grid;gap:20px;} 
.grid-4{grid-template-columns:repeat(4,1fr);} 
.grid-3{grid-template-columns:repeat(3,1fr);} 
.grid-2{grid-template-columns:repeat(2,1fr);} 
.button-group{display:flex;gap:12px;justify-content:center;margin-top:34px;} 
button{background:linear-gradient(135deg,#388e3c 0%,#2e7d32 100%);color:#fff;border:0;padding:14px 24px;font-weight:700;border-radius:25px;cursor:pointer}
.reset-btn{background:linear-gradient(135deg,#757575 0%,#616161 100%);} 
.strand-option{border:2px solid #e0e0e0;border-radius:10px;padding:12px;margin-bottom:10px;cursor:pointer}
.strand-option:hover{border-color:var(--green1);background:#f8fff8}
.strand-option.selected{border-color:var(--green1);background:#e8f5e8}
.strand-title{font-weight:700;color:var(--green1)}
@media (max-width:900px){.grid-4{grid-template-columns:1fr 1fr}.grid-3{grid-template-columns:1fr 1fr}.grid-2{grid-template-columns:1fr}}
@media (max-width:560px){.grid-4,.grid-3{grid-template-columns:1fr}}

.admin-table-container {
  overflow-x: auto; /* Allow horizontal scroll if table is wider than container */
}

.admin-table {
  width: 100%;
  min-width: 1000px; /* Ensure all columns are fully visible */
  border-collapse: collapse;
  table-layout: auto; /* Keep column widths natural */
}

</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const provinceEl = document.getElementById('province');
  const cityEl = document.getElementById('city');
  const brgyEl = document.getElementById('barangay');

  function resetSelect(select, placeholder) {
    select.innerHTML = '';
    const option = document.createElement('option');
    option.value = '';
    option.textContent = placeholder;
    select.appendChild(option);
  }

  // ✅ Load provinces
  fetch('https://psgc.gitlab.io/api/provinces')
    .then(res => res.json())
    .then(provinces => {
      provinces.sort((a, b) => a.name.localeCompare(b.name)).forEach(p => {
        const opt = document.createElement('option');
        opt.value = p.code;
        opt.textContent = p.name;
        provinceEl.appendChild(opt);
      });
    })
    .catch(err => console.error('Error loading provinces:', err));

  // ✅ When province changes → load cities
  provinceEl.addEventListener('change', () => {
    const provCode = provinceEl.value;
    resetSelect(cityEl, 'Select Municipality');
    resetSelect(brgyEl, 'Select Barangay');
    if (!provCode) return;

    fetch(`https://psgc.gitlab.io/api/provinces/${provCode}/cities-municipalities`)
      .then(res => res.json())
      .then(cities => {
        cities.sort((a, b) => a.name.localeCompare(b.name)).forEach(c => {
          const opt = document.createElement('option');
          opt.value = c.code;
          opt.textContent = c.name;
          cityEl.appendChild(opt);
        });
      })
      .catch(err => console.error('Error loading cities:', err));
  });

  // ✅ When city changes → load barangays
  cityEl.addEventListener('change', () => {
    const cityCode = cityEl.value;
    resetSelect(brgyEl, 'Select Barangay');
    if (!cityCode) return;

    fetch(`https://psgc.gitlab.io/api/cities-municipalities/${cityCode}/barangays`)
      .then(res => res.json())
      .then(barangays => {
        barangays.sort((a, b) => a.name.localeCompare(b.name)).forEach(b => {
          const opt = document.createElement('option');
          opt.value = b.name;
          opt.textContent = b.name;
          brgyEl.appendChild(opt);
        });
      })
      .catch(err => console.error('Error loading barangays:', err));
  });
});
</script>
</section>