// FINANCIAL YEAR ACCORDING TO THE DEPARTMENT
document.getElementById("dateInput").addEventListener("change", function () {
  var selectedDate = new Date(this.value);
  var month = selectedDate.getMonth() + 1; // getMonth() returns 0-11
  var year = selectedDate.getFullYear();

  var financialYear;
  if (month >= 4) {
    financialYear = year + "-" + (year + 1).toString().slice(2);
  } else {
    financialYear = year - 1 + "-" + year.toString().slice(2);
  }

  document.getElementById("financialYearInput").value = financialYear;
});

// DEPARTMENT WISE DESIGNATION
document
  .getElementById("departmentSelect")
  .addEventListener("change", function () {
    const selectedDepartment = this.value;
    document.getElementById("departmentName1").value = "GM – ".concat(
      selectedDepartment
    );
    document.getElementById("departmentName2").value = " VP F&A – ".concat(
      selectedDepartment
    );
    document.getElementById("departmentName4").value = " Sr. VP F&A – ".concat(
      selectedDepartment
    );
    document.getElementById("departmentName3").value = "Sr. VP – ".concat(
      selectedDepartment
    );
  });

// LOADING EXPENSE LIMITS ACCORDING TO THE DEPARTMENT AND CALCULATOR
document
  .getElementById("departmentSelect")
  .addEventListener("change", function () {
    const departmentLimits = {
      DCS: 100000,
      "Civil- Buildings": 150000,
      "Civil-Tunl & Infra": 120000,
      "Utility Tunnel MEP": 110000,
      "Civil- Transports": 130000,
      Water: 140000,
      AWCS: 125000,
      STP: 135000,
      ICT: 750000,
      TMS: 160000,
      "Plan, Archi. & EHS": 155000,
      "Landscape & Horti.": 145000,
      "B.D.": 140000,
      Legal: 150000,
      HR: 130000,
      Finance: 120000,
      IFSC: 160000,
      "Environment & Sus": 145000,
      "SEZ (Spl Econ Zon)": 135000,
      "Corporate Comm.": 125000,
    };

    const selectedDepartment = this.value;
    const limit = departmentLimits[selectedDepartment] || 0;
    document.getElementById("overallYearlyLimit").value = limit;
    updateRemainingValue();
  });

document
  .getElementById("presentExpense")
  .addEventListener("input", updateRemainingValue);

function updateRemainingValue() {
  const overallLimit =
    parseFloat(document.getElementById("overallYearlyLimit").value) || 0;
  const previousExpense =
    parseFloat(document.getElementById("upToPreviousExpense").value) || 0;
  const presentExpense =
    parseFloat(document.getElementById("presentExpense").value) || 0;
  const totalCumulativeExpense = previousExpense + presentExpense;

  document.getElementById("totalCumulativeExpense").value =
    totalCumulativeExpense;
  document.getElementById("remainingValue").value =
    overallLimit - totalCumulativeExpense;
}

// FUNCTION TO FETCH DATA OF A PARTICULAR DEPARTMENT AND DOWNLOAD ITS REPORT
async function downloadReport() {
  try {
    const department = document.getElementById("departmentSelect").value;
    const response = await fetch(`fetch_data.php?department=${department}`);
    if (!response.ok) {
      throw new Error("Network response was not ok " + response.statusText);
    }
    const data = await response.json();
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Report");
    XLSX.writeFile(wb, `${department}_report.xlsx`);
  } catch (error) {
    console.error("Failed to fetch data:", error);
  }
}

// FUNCTION TO FETCH ALL THE DATA AND DOWNLOAD ITS REPORT (ENTIRE DATABASE IN EXCEL)
async function downloadAllReport() {
  try {
    const response = await fetch("fetch_data.php");
    if (!response.ok) {
      throw new Error("Network response was not ok " + response.statusText);
    }
    const data = await response.json();
    const ws = XLSX.utils.json_to_sheet(data);
    const wb = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(wb, ws, "Report");
    XLSX.writeFile(wb, "entire_database_report.xlsx");
  } catch (error) {
    console.error("Failed to fetch data:", error);
  }
}

// LOAD FORM DATA IF Approval Note No. EXISTS
document
  .getElementById("approvalNoteNo")
  .addEventListener("change", function () {
    const approvalNoteNo = this.value;
    if (approvalNoteNo) {
      fetch(`get_form_details.php?approvalNoteNo=${approvalNoteNo}`)
        .then((response) => response.json())
        .then((data) => {
          if (data.success) {
            document.getElementById("approvalNote").value = data.approvalNote;
            document.getElementById("dateInput").value = data.date;
            document.getElementById("expenseType").value = data.expenseType;
            document.getElementById("departmentSelect").value = data.department;
            document.getElementById("financialYearInput").value =
              data.financialYear;
            document.getElementById("subjectOfWork").value = data.subjectOfWork;
            document.getElementById("Scope").value = data.Scope;
            document.getElementById("locationOfWork").value =
              data.locationOfWork;
            document.getElementById("boqReference").value = data.boqReference;
            document.getElementById("technicalJustification").value =
              data.technicalJustification;
            document.getElementById("defectRecoveryMode").value =
              data.defectRecoveryMode;
            document.getElementById("reasonForUrgency").value =
              data.reasonForUrgency;
            document.getElementById("agencyName").value = data.agencyName;
            document.getElementById("agencyQualification").value =
              data.agencyQualification;
            document.getElementById("workDuration").value = data.workDuration;
            document.getElementById("wbsElement").value = data.wbsElement;
            document.getElementById("presentExpense").value =
              data.presentExpense;
            document.getElementById("workStatus").value = data.workStatus;
            document.getElementById("departmentName").value =
              data.departmentName;
          } 
        });
      alert("Kindly re-select department after the form is populated");
    }
  });
