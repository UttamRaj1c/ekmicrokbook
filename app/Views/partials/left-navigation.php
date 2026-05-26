<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sidebar with Sub Sidebars and Toggle</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@200;700&display=swap');

    body {
      font-family: 'Inter', sans-serif;
      background-color: rgb(255, 255, 255);
      overflow-x: hidden;
    }



    .sidenav {
      position: fixed;
      width: 250px;
      height: 100%;
      background-color: #405189;
      color: #fff;
      transition: transform 0.3s ease;
      transform: translateX(0);
      z-index: 998;
      border-right: solid 2px rgb(82, 82, 82);
    }

    .sidenav.hidden {
      transform: translateX(-280px);
    }

    .main-buttons {
      list-style-type: none;
      margin: 100px 0 0 0;
      padding: 0;
    }

    .main-buttons>li {
      color:rgb(255, 255, 255) !important;
      font-size: 14px !important;
      font-family: "Inter", sans-serif !important;
      position: relative;
      letter-spacing: 1px !important;
      font-weight: 300;
      cursor: pointer;
      padding: 5px 10px !important;
      margin: 5px 20px;
    }

    .main-buttons>li:hover {
      background-color:rgb(52, 67, 118);
      border-radius: 7px;
    }

    .main-buttons>li.active {
      background-color: rgb(52, 67, 118) !important;
      /* border-left: 4px solid #fff; */
      border-radius: 7px;
    }

    .sub-sidebar {
      position: fixed;
      top: 0;
      width: 250px;
      left: -250px;
      height: 100%;
      background-color: #405189;
      color: #fff;
      overflow-y: auto;
      transition: left 0.3s ease;
      padding-top: 64px;
      z-index: 999;
      border-right: solid 2px rgb(82, 82, 82);
    }

    .sub-sidebar.active {
      left: 0;
    }

    .sub-sidebar h3 {
      margin: 0;
      padding: 16px 24px;
      border-bottom: 1px solid #444;
      text-transform: uppercase;
      letter-spacing: 1px;
      font-size: 14px;
    }

    .sub-sidebar ul {
      list-style-type: none;
      padding: 0;
      margin: 0;
    }

    .sub-sidebar ul li {
      padding: 12px 24px;
      cursor: pointer;
    }

    .sub-sidebar ul li:hover {
      background-color: rgb(52, 67, 118);
    }

    .sub-sidebar ul li.active {
      background-color: rgb(43, 57, 101) !important;
      border-radius: 7px;
    }

    .go-back {
      position: absolute;
      margin-top: 8px;
      right: 10px;
      font-size: 30px;
      cursor: pointer;
      color: #ffffff;
    }

    .sub_menu_li li {
      color:rgb(255, 255, 255) !important;
      font-size: 14px !important;
      font-family: "Inter", sans-serif !important;
      letter-spacing: 1px;
      font-weight: 300;
      cursor: pointer;
      padding: 5px 10px !important;
      margin: 5px 20px;
    }

    .sub_menu_li li:hover {
      background-color: rgb(52, 67, 118);
      border-radius: 7px;
    }

    .sub_menu_li li.active {
      background-color: rgb(255, 0, 0);
      /* border-left: 4px solid #fff; */
    }

    .nested-submenu {
      list-style: none;
      padding-left: 20px;
      display: none;
    }

    .nested-submenu li {
      padding: 5px 10px;
      margin: 5px 10px;
      color:rgb(255, 255, 255) !important;
      font-size: 13px;
      cursor: pointer;
    }

    .nested-submenu li:hover {
      background-color: rgb(52, 67, 118) !important;
      border-radius: 5px;
    }

    .nested-submenu li.active {
      background-color: rgb(145, 255, 0) !important;
      /* border-left: 4px solid #fff; */
    }

    .active_sub_li_background_color {
      background-color: #405189 !important;
    }

    .sidebar_a_tag {
      color:rgb(255, 255, 255);
    }

    .default_li{
      padding: 5px 10px;
      margin: 5px 10px;
      color:rgb(255, 255, 255) !important;
      font-size: 13px;
      cursor: pointer;
    }

    .default_li:hover{
       background-color: rgb(52, 67, 118) !important;
      border-radius: 5px;

    }
  </style>
</head>

<body>



  <!-- Main Sidebar -->
  <nav class="sidenav" id="mainSidebar">
    <ul class="main-buttons">
      <li onclick="openSubSidebar('roc', this)">
        <i class="bx bx-star"></i> ROC
      </li>
      <li onclick="openSubSidebar('billing', this)">
        <i class="bx bx-star"></i> Billing
      </li>
      <li onclick="openSubSidebar('office', this)">
        <i class="bx bx-star"></i> Office
      </li>
      <li onclick="openSubSidebar('workshop', this)">
        <i class="bx bx-star"></i> WorkShop
      </li>
    </ul>
  </nav>

  <!-- Sub Sidebar -->
  <div class="sub-sidebar" id="subSidebar">
    <div class="go-back" onclick="closeSubSidebar()">
      <!-- <i class="fa fa-times"></i> -->
      <i class="fa fa-xmark"></i>
    </div>
    <h3 id="subSidebarTitle" style="color: #fff;">Submenu</h3>
    <ul id="subSidebarContent" class="sub_menu_li">
      <!-- Dynamic content -->
    </ul>
  </div>

  <script>
    const mainSidebar = document.getElementById("mainSidebar");
    const subSidebar = document.getElementById("subSidebar");
    const subSidebarTitle = document.getElementById("subSidebarTitle");
    const subSidebarContent = document.getElementById("subSidebarContent");

    // function toggleSidebar() {
    //   mainSidebar.classList.toggle("hidden");
      
    // }


    function toggleSidebar() {
  const mainTag = document.getElementById("toggle_effect_with_sidebar");
  mainSidebar.classList.toggle("hidden");

  // Add sj1910 class when sidebar is hidden
  if (mainSidebar.classList.contains("hidden")) {
    mainTag.classList.remove("toggle_effect_with_sidebar_class");
  } else {
    mainTag.classList.add("toggle_effect_with_sidebar_class");
  }
}

  

    function openSubSidebar(option, element) {
      // Set active on main sidebar
      document.querySelectorAll('.main-buttons li').forEach(li => li.classList.remove('active'));
      element.classList.add('active');

      subSidebar.classList.add("active");
      subSidebarTitle.innerText = option + " Submenu";

      let content = '';

      if (option === "roc") {
        content = `
        <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/clientTypeMaster'); ?>">Quick Client Setup</a></li>
        <li onclick="toggleNested(this),setActive(this)">Data Center
          <i class="fa-solid fa-angle-right float-end"></i>
            <ul class="nested-submenu">
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/directorSearch'); ?>">Director</a></li>
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/shoreholderSearch'); ?>">Shareholder</a></li>
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/auditorSearch'); ?>">Auditor</a></li>
           <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/suppliersSearch'); ?>">Suppliers</a></li>
            <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/employeesSearch'); ?>">Employees</a></li>
            </ul>
          </li>
          <li onclick="toggleNested(this),setActive(this)">Transactions
            <i class="fa-solid fa-angle-right float-end"></i>
              <ul class="nested-submenu">
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/directorList'); ?>">Director</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/shareholderList'); ?>">Shareholder</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/capitalList'); ?>">Capital</a></li>
              </ul>
          </li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Compliance Tracker</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/leadsManagementList'); ?>">Task Management</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Reports & Records</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Statutory Registers</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Documents</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Resolutions</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Minutes</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">EkMicro Note Book</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Talk to Team</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">White Board</a></li>
          <li onclick="toggleNested(this),setActive(this)">My Settings
          <i class="fa-solid fa-angle-right float-end"></i>
              <ul class="nested-submenu">
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/partyGroupAdd'); ?>">Party Group Master</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/partyGroupSubAdd'); ?>">Party Group Sub Master</a></li>
              </ul>
          </li>
        `;
      } else if (option === "billing") {
        content = `
          <li onclick="setActive(this)">Bill</li>
          <li onclick="setActive(this)">Receipts</li>
          <li onclick="setActive(this)">Payments</li>
          <li onclick="setActive(this)">Ledgers</li>
          <li onclick="setActive(this)">Expenses</li>
          <li onclick="setActive(this)">Purchases</li>
          <li onclick="setActive(this)">Fixed Assets</li>
          <li onclick="setActive(this)">Reports</li>
          <li onclick="setActive(this)">Bulk Actions</li>
          <li onclick="setActive(this)">EkMicro Note Book</li>
          <li onclick="setActive(this)">White Board</li>
          <li onclick="setActive(this)">My Settings</li>
        `;
      } else if (option === "office") {
        content = `
         <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/clientTypeMaster'); ?>">Quick Client Setup</a></li>
        <li onclick="toggleNested(this),setActive(this)">Data Center
          <i class="fa-solid fa-angle-right float-end"></i>
            <ul class="nested-submenu">
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/directorSearch'); ?>">Director</a></li>
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/shoreholderSearch'); ?>">Shareholder</a></li>
              <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/auditorSearch'); ?>">Auditor</a></li>
            </ul>
          </li>
          <li onclick="toggleNested(this),setActive(this)">Transactions
            <i class="fa-solid fa-angle-right float-end"></i>
              <ul class="nested-submenu">
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/directorList'); ?>">Director</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/shareholderList'); ?>">Shareholder</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/capitalList'); ?>">Capital</a></li>
              </ul>
          </li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Compliance Tracker</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/leadsManagementList'); ?>">Task Management</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Reports & Records</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Statutory Registers</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Documents</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Resolutions</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Minutes</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">EkMicro Note Book</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">Talk to Team</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="">White Board</a></li>
          <li onclick="toggleNested(this),setActive(this)">My Settings
          <i class="fa-solid fa-angle-right float-end"></i>
              <ul class="nested-submenu">
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/partyGroupAdd'); ?>">Party Group Master</a></li>
                <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/partyGroupSubAdd'); ?>">Party Group Sub Master</a></li>
              </ul>
          </li>
        `;
      }else if(option === "workshop"){
        content = `
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/complianceCreation'); ?>">Compliance Creation</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/complianceCalendar'); ?>">Calendar View</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/complianceSetup'); ?>">Compliance Master</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/minutesSettings'); ?>">Minutes Settings</a></li>
          <li onclick="setActive(this)"><a class="sidebar_a_tag" href="<?= base_url('/meetingList'); ?>">Create Minutes</a></li>
        
        `
      }

      subSidebarContent.innerHTML = content;
    }

    function closeSubSidebar() {
      subSidebar.classList.remove("active");
    }

    function toggleNested(element) {

      const submenu = element.querySelector(".nested-submenu");
      if (submenu) {
        document.querySelectorAll('#subSidebarContent li').forEach(li => li.classList.remove('active'));
        document.querySelectorAll('.nested-submenu li').forEach(li => li.classList.remove('active'));
        element.classList.add('active_sub_li_background_color');
        event.stopPropagation(); // Prevent triggering parent li click
        submenu.style.display = submenu.style.display === "block" ? "none" : "block";
      }
    }

    function setActive(element) {
      document.querySelectorAll('#subSidebarContent li').forEach(li => li.classList.remove('active'));
      document.querySelectorAll('.nested-submenu li').forEach(li => li.classList.remove('active'));
      element.classList.add('active');
      event.stopPropagation(); // Prevent triggering parent li click
    }
  </script>

</body>

</html>