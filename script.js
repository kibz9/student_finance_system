/* --------------------------
     SIGNUP FUNCTION
--------------------------- */
function signup() {
  let user = document.getElementById("signupUser").value;
  let pass = document.getElementById("signupPass").value;

  if (user === "" || pass === "") {
    alert("Please fill all fields.");
    return;
  }

  localStorage.setItem("user", user);
  localStorage.setItem("pass", pass);

  alert("Account Created Successfully!");
}

/* --------------------------
        LOGIN FUNCTION
--------------------------- */
function login() {
  let enteredUser = document.getElementById("loginUser").value;
  let enteredPass = document.getElementById("loginPass").value;

  let storedUser = localStorage.getItem("user");
  let storedPass = localStorage.getItem("pass");
//logins correct  incorrect dont  log in
  if (enteredUser === storedUser && enteredPass === storedPass) {

    document.getElementById("auth-screen").classList.add("hidden");
    document.getElementById("dashboard").classList.remove("hidden");

    initializeCharts();

  } else {
    alert("Incorrect username or password.");
  }
}

/* --------------------------
    TAB SWITCHING LOGIC
--------------------------- */
document.getElementById("loginTab").onclick = () => switchTab("login");
document.getElementById("signupTab").onclick = () => switchTab("signup");

function switchTab(tab) {
  document.getElementById("loginForm").classList.remove("active");
  document.getElementById("signupForm").classList.remove("active");
  document.getElementById("loginTab").classList.remove("active");
  document.getElementById("signupTab").classList.remove("active");

  if (tab === "login") {
    document.getElementById("loginForm").classList.add("active");
    document.getElementById("loginTab").classList.add("active");
  } else {
    document.getElementById("signupForm").classList.add("active");
    document.getElementById("signupTab").classList.add("active");
  }
}

/* --------------------------
    BUDGET APP FUNCTIONS
--------------------------- */
let balance = 0;
let totalIncome = 0;
let totalExpense = 0;

let lineLabels = [];
let lineData = [];

let pieChart;
let lineChart;

function updateBalance() {
  document.getElementById("balance").innerText = "KSh" + balance.toFixed(2);
}

function addTransaction() {
  let desc = document.getElementById("desc").value;
  let amount = Number(document.getElementById("amount").value);
  let type = document.getElementById("type").value;

  if (desc === "" || amount <= 0) {
    alert("Enter valid details");
    return;
  }

  let sign = type === "income" ? 1 : -1;
  balance += amount * sign;
  updateBalance();

  if (type === "income") totalIncome += amount;
  else totalExpense += amount;

  lineLabels.push(desc);
  lineData.push(balance);

  updateCharts();

  const list = document.getElementById("transactionList");

  let div = document.createElement("div");
  div.className = "transaction-item";

  div.innerHTML = `
    <span>${desc} — KSh${amount}</span>
    <button class="delete-btn" onclick="removeTransaction(this, ${amount}, '${type}')">Delete</button>
  `;

  list.appendChild(div);

  document.getElementById("desc").value = "";
  document.getElementById("amount").value = "";
}

function removeTransaction(btn, amount, type) {
  let sign = type === "income" ? 1 : -1;
  balance -= amount * sign;
  updateBalance();

  if (type === "income") totalIncome -= amount;
  else totalExpense -= amount;

  updateCharts();

  btn.parentElement.remove();
}

/* --------------------------
       CHARTS
--------------------------- */
function initializeCharts() {
  const pieCtx = document.getElementById("pieChart").getContext("2d");
  const lineCtx = document.getElementById("lineChart").getContext("2d");
// pie chart  
  pieChart = new Chart(pieCtx, {
    type: "pie",
    data: {
      labels: ["Income", "Expense"],
      datasets: [{
        data: [totalIncome, totalExpense],
        backgroundColor: ["#00aaff", "#ff0033"]
      }]
    }
  });
// trend chart 
  lineChart = new Chart(lineCtx, {
    type: "line",
    data: {
      labels: lineLabels,
      datasets: [{
        label: "Balance Trend",
        data: lineData,
        borderColor: "#00aaff",
        tension: 0.3
      }]
    }
  });
}
// pie chart and trendchart
function updateCharts() {
  if (!pieChart || !lineChart) return;

  pieChart.data.datasets[0].data = [totalIncome, totalExpense];
  pieChart.update();
// line chart and bar chart
  lineChart.data.labels = lineLabels;
  lineChart.data.datasets[0].data = lineData;
  lineChart.update();
}