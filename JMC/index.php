<?php
require_once __DIR__ . '/lib/assets.php';
?>
<!doctype html>
<html>
  <head>
    <title>Job Manhour Category</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="UTF-8" />

    <link rel="stylesheet" href="<?= asset_url('css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('css/boxicons.css') ?>" />
    <link
      rel="stylesheet"
      type="text/css"
      href="<?= asset_url('css/font-awesome.css') ?>"
    />
    <link rel="stylesheet" href="<?= asset_url('css/jmc.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('../tailwindcss/output.css') ?>" />

    <script src="<?= asset_url('js/jquery.js') ?>"></script>
    <script src="<?= asset_url('js/jquery.inview.min.js') ?>"></script>
    <script src="<?= asset_url('js/bootstrap.min.js') ?>"></script>
    <script src="<?= asset_url('js/newmain.js') ?>"></script>
    <script src="<?= asset_url('jquery-ui-1.13.2/jquery-ui.min.js') ?>"></script>
    <link rel="stylesheet" href="<?= asset_url('../css/whats-new.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('../css/sidebar-logo.css') ?>" />
    <script src="<?= asset_url('../js/release-history.js') ?>" data-notes="<?= asset_url('../data/whats-new.json') ?>"></script>
    <script src="<?= asset_url('../js/whats-new.js') ?>"></script>
  </head>
  <body>
    <!--#region MODAL START-->
    <!--#region DELETE JOB REQUEST DESCRIPTION MODAL -->
    <div
      class="modal fade"
      id="deleteJRDModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">JMC Info</h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body fs-4">Delete this entry?</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="deleteJob">
              Yes
            </button>
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
              id="cancelDelJob"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region DELETE ITEM OF WORKS MODAL -->
    <div
      class="modal fade"
      id="deleteItemModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">JMC Info</h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body fs-4">Delete this entry?</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="deleteItem">
              Yes
            </button>
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
              id="cancelDelItem"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region DELETE PROJECT MODAL -->
    <div
      class="modal fade"
      id="deleteProjModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">JMC Info</h1>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body fs-4">Delete this entry?</div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="deleteProj">
              Yes
            </button>
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
              id="cancelDelProj"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region ADD PROJECT MODAL -->
    <div
      class="modal fade"
      id="addProjModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">
              Project Info
            </h1>
            <button
              type="button"
              class="btn-close cancelProj"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="row px-3">
              <div class="col-12 mb-2">
                <label for="projTitle" class="form-label">Project Name</label>
                <input
                  type="text"
                  class="form-control"
                  id="projTitle"
                  placeholder="Input project name"
                  required
                />
                <span
                  class="col-12 col-md-6 mt-1 alert-danger text-danger"
                  id="pr1"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2">
                <label for="projOrder" class="form-label">Order #</label>
                <input
                  type="text"
                  class="form-control"
                  id="projOrder"
                  placeholder="Input order no."
                  required
                />
                <span
                  class="col-12 col-md-6 mt-1 alert-danger text-danger"
                  id="pr2"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2">
                <label for="projBUIC" class="form-label">BU in Charge</label>
                <div class="input-group">
                  <select class="form-select" id="projBUIC" required>
                    <option value="" disabled selected>Select Group</option>
                    <option>CRY</option>
                  </select>
                </div>
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="pr3"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2">
                <label for="projCategory" class="form-label">Category</label>
                <select class="form-select" id="projCategory" required>
                  <option value="0" selected>KHI Direct</option>
                  <option value="1">KHI Indirect</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="addProj">
              ADD
            </button>
            <button
              type="button"
              class="btn btn-secondary cancelProj"
              data-bs-dismiss="modal"
              id="cancelAddProj"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region ADD ITEM OF WORKS MODAL -->
    <div
      class="modal fade"
      id="addItemModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">
              Item of Works Info
            </h1>
            <button
              type="button"
              class="btn-close cancelItem"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="row px-3">
              <div class="col-12 mb-2">
                <label for="itemTitle" class="form-label">Item of Works</label>
                <input
                  type="text"
                  class="form-control"
                  id="itemTitle"
                  placeholder="Input item of works"
                  required
                />
                <span
                  class="col-12 col-md-6 mt-1 alert-danger text-danger"
                  id="i1"
                  role="alert"
                ></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="addItem">
              ADD
            </button>
            <button
              type="button"
              class="btn btn-secondary cancelItem"
              data-bs-dismiss="modal"
              id="cancelAddItem"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region ADD JOB REQUEST DESCRIPTION MODAL -->
    <div
      class="modal fade"
      id="addJrdModal"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">
              Job Request Description Info
            </h1>
            <button
              type="button"
              class="btn-close cancelJob"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="row px-3">
              <div class="col-12 mb-2" id="afterEngr">
                <label for="jrdTitle" class="form-label"
                  >Job Request Description</label
                >
                <input
                  type="text"
                  class="form-control"
                  id="jrdTitle"
                  placeholder="Input Job Request Description"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j1"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdSheet" class="form-label">No. of Sheet</label>
                <input
                  type="number"
                  placeholder="#"
                  class="form-control"
                  id="jrdSheet"
                  min="0"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j2"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdPaper" class="form-label">Paper Size</label>
                <div class="input-group col-8">
                  <select class="form-select" id="jrdPaper" required>
                    <option value="" hidden selected>Select paper size</option>
                    <option>A1</option>
                    <option>A2</option>
                    <option>A3</option>
                    <option>A4</option>
                  </select>
                </div>
                <div class="col-12 mb-2 engr">
                  <label for="jrdDraw" class="form-label"
                    >Drawing/Document Name</label
                  >
                  <input
                    type="text"
                    class="form-control"
                    id="jrdDraw"
                    placeholder="Input Drawing/Document Name"
                    required
                  />
                  <span
                    class="col-12 mt-1 alert-danger text-danger"
                    id="j9"
                    role="alert"
                  ></span>
                </div>
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j3"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdKhiDate" class="form-label">KHI Date</label>
                <input
                  type="date"
                  class="form-control"
                  id="jrdKhiDate"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j4"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdCharge" class="form-label">KHI in Charge</label>
                <input
                  type="text"
                  class="form-control"
                  id="jrdCharge"
                  placeholder="Input Employee"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j5"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdKhiDl" class="form-label">KHI Deadline</label>
                <input
                  type="date"
                  class="form-control"
                  id="jrdKhiDl"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j6"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdKdtDl" class="form-label">KDT Deadline</label>
                <input
                  type="date"
                  class="form-control"
                  id="jrdKdtDl"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j7"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdMh" class="form-label">Expected Manhour</label>
                <input
                  type="number"
                  placeholder="#"
                  class="form-control"
                  min="0"
                  id="jrdMh"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j8"
                  role="alert"
                ></span>
              </div>
              <div class="col-12 mb-2 engr">
                <label for="jrdPrep" class="form-label"
                  >KHI Preparing Manhour</label
                >
                <input
                  type="number"
                  placeholder="#"
                  class="form-control"
                  min="0"
                  id="jrdPrep"
                  required
                />
                <span
                  class="col-12 mt-1 alert-danger text-danger"
                  id="j9"
                  role="alert"
                ></span>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="addJob">
              ADD
            </button>
            <button
              type="button"
              class="btn btn-secondary cancelJob"
              data-bs-dismiss="modal"
              id="cancelAddJob"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#region ADD USER ACCESS -->
    <div
      class="modal fade"
      id="addEmpAccess"
      data-bs-backdrop="static"
      data-bs-keyboard="false"
      tabindex="-1"
      aria-labelledby="staticBackdropLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-2" id="staticBackdropLabel">JMC Info</h1>
            <button
              type="button"
              class="btn-close cancelItem"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="row px-3">
              <div class="col-12 mb-2">
                <h4 class="m-0">Add Project Access to Employee</h4>
              </div>
              <div class="col-12 mb-2">
                <label for="shareGroup" class="form-label">Group</label>
                <!-- <select class="selectpicker form-control" id="empName" data-live-search="true">
                    <option data-tokens="ketchup mustard">Hot Dog, Fries and a Soda</option>
                    <option data-tokens="mustard">Burger, Shake and a Smile</option>
                    <option data-tokens="frosting">Sugar, Spice and all things nice</option>
                  </select> -->
                <select class="form-select" id="shareGroup">
                  <option selected>Select Group</option>
                  <option value="1">SYS</option>
                  <option value="2">ENV</option>
                  <option value="3">EE</option>
                </select>
                <span
                  class="col-12 col-md-6 mt-1 alert-danger text-danger"
                  id="a1"
                  role="alert"
                ></span>
              </div>

              <div class="col-12 mb-2">
                <label for="shareEmployee" class="form-label">Employee</label>
                <select class="form-select" id="shareEmployee" disabled>
                  <option selected>Select Employee</option>
                  <option value="1">EMP 1</option>
                  <option value="2">AMP 2</option>
                  <option value="3">EMP 3</option>
                </select>
                <span
                  class="col-12 col-md-6 mt-1 alert-danger text-danger"
                  id="a2"
                  role="alert"
                ></span>
              </div>

              <div class="col-12 mt-3 mb-2">
                <h4 class="m-0">Employees with Access on this Project</h4>
              </div>
              <div class="col-12 mb-2 overflow-auto" style="height: 300px">
                <table class="table table-striped">
                  <thead>
                    <tr class="sticky-top bg-light">
                      <th>Employee</th>
                      <th>Group</th>
                      <th>Option</th>
                    </tr>
                  </thead>
                  <tbody id="sharedList">
                    <tr>
                      <td>Collene Medrano</td>
                      <td>SYS</td>
                      <td>
                        <button class="btn btn-danger" title="remove">
                          <i class="bx bx-trash fs-5"></i>
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-danger"
              style="background-color: #3980c7; border-color: #3980c7"
              id="shareAccess"
            >
              ADD
            </button>
            <button
              type="button"
              class="btn btn-secondary cancelAccess"
              data-bs-dismiss="modal"
              id="cancelShareAccess"
            >
              Cancel
            </button>
          </div>
        </div>
      </div>
    </div>
    <!--#endregion-->

    <!--#endregion-->

    <div class="sidebar close fixed-top">
      <div
        class="position-relative d-flex justify-content-between align-items-center"
      >
        <a
          class="row-cols-12 logo-details"
          style="text-decoration: none"
          href="#"
        >
          <!-- <i class='bx bxs-book-open' ></i> -->
          <div
            class="d-flex justify-content-center align-items-center"
            style="line-height: 50px; min-width: 78px; height: 50px"
          >
            <img src="<?= asset_url('../images/logo.png') ?>" alt="logo" />
          </div>
          <span class="logo_name text-start">WEB JMR</span>
        </a>
        <div
          class="col-2 align-items-center"
          style="font-size: 35px; height: 60px"
        >
          <i
            class="bx bx-menu position-relative menu-two mx-0 px-0"
            style="top: 10px; color: #fff"
          ></i>
        </div>
      </div>

      <ul class="nav-links m-0" id="navigationLinks">
        <li id="drLink">
          <div class="iocn-link">
            <a class="row-cols-12" href="../DailyReport">
              <i class="bx bx-calendar-event"></i>

              <span class="link_name col-9">Daily Report</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name" href="../DailyReport">Daily Report</a></li>
          </ul>
        </li>
        <li id="planningLink" style="display: none">
          <div class="iocn-link">
            <a class="row-cols-12" href="../Planning/">
              <i class="bx bx-book-bookmark"></i>
              <span class="link_name col-9">Planning</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name" href="../Planning/">Planning</a></li>
          </ul>
        </li>
        <li id="tempAccessLink">
          <div class="iocn-link">
            <a href="../DRTemporaryAccess/">
              <i class="bx bx-lock-open-alt"></i>
              <span class="link_name">DR Access Request</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li>
              <a class="link_name" href="../DRTemporaryAccess/">
                DR Access Request
              </a>
            </li>
          </ul>
        </li>
        <li id="drapprovals" style="display: none;">
          <div class="iocn-link">
            <a href="../DailyReportApprovals/">
              <svg
                class="nav-svg"
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 24 24"
                fill="currentColor"
                aria-hidden="true"
              >
                <path
                  d="M19 9.09V6c0-.55-.45-1-1-1h-3.09L12.7 2.79a.996.996 0 0 0-1.41 0L9.08 5H5.99c-.55 0-1 .45-1 1v3.09L2.78 11.3a.996.996 0 0 0 0 1.41l2.21 2.21v3.09c0 .55.45 1 1 1h3.09l2.21 2.21c.2.2.45.29.71.29s.51-.1.71-.29l2.21-2.21h3.09c.55 0 1-.45 1-1v-3.09l2.21-2.21a.996.996 0 0 0 0-1.41l-2.21-2.21Zm-1.71 4.71a1 1 0 0 0-.29.71v2.5h-2.5c-.27 0-.52.11-.71.29L12 19.09l-1.79-1.79a1 1 0 0 0-.71-.29H7v-2.5c0-.27-.11-.52-.29-.71l-1.79-1.79 1.79-1.79A1 1 0 0 0 7 9.51v-2.5h2.5c.27 0 .52-.11.71-.29L12 4.93l1.79 1.79c.19.19.44.29.71.29H17v2.5c0 .27.11.52.29.71l1.79 1.79z"
                ></path>
                <path
                  d="m11 12.59-1.29-1.3-1.42 1.42 2.71 2.7 4.71-4.7-1.42-1.42z"
                ></path>
              </svg>

              <span class="link_name">DR Approvals</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li>
              <a class="link_name" href="../DailyReportApprovals/">
                Daily Report Approvals
              </a>
            </li>
          </ul>
        </li>
        <li id="jmcLink">
          <div class="iocn-link">
            <a class="row-cols-12 ey">
              <i class="bx bx-briefcase"></i>
              <span class="link_name col-9">JMC</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name">Job Manhour Category</a></li>
          </ul>
        </li>
        <li id="repLink">
          <div class="iocn-link">
            <a class="row-cols-12" href="../Reports">
              <i class="bx bxs-report"></i>
              <span class="link_name col-9">Reports</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name" href="../Reports">Reports</a></li>
          </ul>
        </li>
        <li id="overtimeLink">
          <div class="iocn-link">
            <a class="row-cols-12" href="/../overtime/">
              <i class="bx bx-time-five"></i>
              <span class="link_name col-9">Web Overtime</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li>
              <a class="link_name" href="../../overtime/request">Web Overtime</a>
            </li>
          </ul>
        </li>
      </ul>

      <div class="position-relative">
        <a
          class="row-cols-12 logo-details"
          style="text-decoration: none"
          href="../../"
        >
          <div
            class="d-flex justify-content-center align-items-center"
            style="line-height: 50px; min-width: 78px; height: 50px"
          >
            <i class="bx bxs-home text-light fs-3"></i>
          </div>
          <span class="logo_name home text-start">KDT Portal</span>
        </a>
        <div
          class="col-2 align-items-center"
          style="font-size: 35px; height: 60px"
        >
          <i
            class="bx bx-menu position-relative menu-two mx-0 px-0"
            style="top: 10px; color: #fff"
          ></i>
        </div>
      </div>
    </div>
    <section class="home-section m-0">
      <div class="home-topbar sticky-top" style="z-index: 1230">
        <i class="bx bx-menu position-relative menu-one mx-0 px-0"></i>

        <div class="d-flex float-end justify-content-center text-center">
          <div class="user-name p-2">
            <h5>Hello, <span class="hello-user">User</span></h5>
          </div>
        </div>
      </div>
      <div class="home-content position-relative p-0" id="home-content">
        <div class="jmc p-4 position-relative">
          <div class="mainBody position-relative">
            <div class="project row m-0">
              <div class="page-title col-12 p-0 m-0">
                <h1 class="title ps-2 m-0">JMC</h1>
                <div class="col-12 col-md-4 col-lg-3 m-0 pt-1">
                  <label for="myGroup" class="form-label">Group</label>
                  <select id="myGroup" class="form-select"></select>
                </div>
              </div>

              <div class="content position-relative shadow my-3">
                <div
                  class="title p-3 d-flex justify-content-between align-items-center row"
                >
                  <h1 class="col-12 col-lg-6">Project</h1>
                  <div
                    class="jmc-proj-actions col-12 col-lg-6 d-flex justify-content-end gap-2 mt-2 mt-lg-0"
                  >
                    <a
                      id="importJMC"
                      href="/web-jmr/jmc"
                      class="btn btn-import fw-bold text-center shadow flex-fill"
                    >
                      <i class="bx bx-import p-0"></i> IMPORT
                    </a>
                    <button
                      id="addJMC"
                      class="btn btn-add fw-bold text-center shadow flex-fill"
                      data-bs-toggle="modal"
                      data-bs-target="#addProjModal"
                    >
                      <i class="bx bxs-plus-circle p-0"></i> ADD ENTRY
                    </button>
                  </div>
                  <div class="col-12 mt-2">
                    <div class="jmc-search">
                      <i class="bx bx-search"></i>
                      <input
                        type="search"
                        id="searchProj"
                        class="form-control"
                        placeholder="Search project, order #, BU, or category..."
                        aria-label="Search projects"
                      />
                    </div>
                  </div>
                </div>
                <div class="table-container overflow-auto">
                  <table class="table table-striped table-hover">
                    <thead class="text-center sticky-top">
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Order #</th>
                        <th>BU in Charge</th>
                        <th>Category</th>
                        <th>Active</th>
                        <th>Option</th>
                      </tr>
                    </thead>
                    <tbody id="projTable">
                      <tr class="text-center">
                        <td id="hoverProjNext">
                          <span class="projPrio">1</span
                          ><span class="projIcon"
                            ><i class="bx bxs-right-arrow fs-3 m-0 p-0"></i
                          ></span>
                        </td>
                        <td>40ft Liquid Hydrogen Container</td>
                        <td>61H2G01</td>
                        <td>CRY</td>
                        <td>KHI Direct</td>
                        <td>
                          <div class="form-check form-switch p-0">
                            <input
                              class="checkbox"
                              type="checkbox"
                              role="switch"
                              id="flexSwitchCheckChecked"
                            />
                          </div>
                        </td>
                        <td>
                          <button class="btn btn-warning" id="editProj-btn">
                            <i class="bx bx-edit fs-5"></i>
                          </button>
                          <button
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteProjModal"
                          >
                            <i class="bx bx-trash fs-5"></i>
                          </button>
                        </td>
                      </tr>
                      <tr class="text-center">
                        <td id="hoverProjNext">
                          <span class="projPrio">2</span
                          ><span class="projIcon"
                            ><i class="bx bxs-right-arrow fs-3 m-0 p-0"></i
                          ></span>
                        </td>
                        <td>Nitric Acid Plant Estimation</td>
                        <td>61R2239-E120</td>
                        <td>CHE</td>
                        <td>KHI Direct</td>
                        <td>
                          <div class="form-check form-switch p-0">
                            <input
                              class="checkbox"
                              type="checkbox"
                              role="switch"
                              id="flexSwitchCheckChecked"
                            />
                          </div>
                        </td>
                        <td>
                          <button class="btn btn-warning" id="editProj-btn">
                            <i class="bx bx-edit fs-5"></i>
                          </button>
                          <button
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteProjModal"
                          >
                            <i class="bx bx-trash fs-5"></i>
                          </button>
                        </td>
                      </tr>
                      <tr class="text-center dontMove">
                        <td id="hoverProjNext">
                          <span class="projPrio">3</span
                          ><span class="projIcon"
                            ><i class="bx bxs-right-arrow fs-3 m-0 p-0"></i
                          ></span>
                        </td>
                        <td>Procurement Training Step-2</td>
                        <td>61W2241-P430</td>
                        <td>CHE</td>
                        <td>KHI Direct</td>
                        <td>
                          <div class="form-check form-switch p-0">
                            <input
                              class="checkbox"
                              type="checkbox"
                              role="switch"
                              id="flexSwitchCheckChecked"
                            />
                          </div>
                        </td>
                        <td>
                          <button class="btn btn-warning" id="editProj-btn">
                            <i class="bx bx-edit fs-5"></i>
                          </button>
                          <button
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteProjModal"
                          >
                            <i class="bx bx-trash fs-5"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="item row m-0 d-none">
              <div class="page-title col-12 p-0 m-0">
                <h1 class="title ps-2 m-0">JMC</h1>
                <div
                  class="breadcrumbar text-start pt-2 fs-5"
                  style="--bs-breadcrumb-divider: &quot;>&quot;"
                >
                  <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item">
                      <a
                        id="projectPage"
                        style="
                          color: #fc9842;
                          font-weight: 500;
                          text-decoration: none;
                          cursor: pointer;
                        "
                        >Project</a
                      >
                    </li>
                    <li class="breadcrumb-item active text-light">
                      Item of Works
                    </li>
                  </ol>
                </div>
              </div>

              <div class="col-12 content position-relative my-3">
                <div
                  class="title p-3 d-flex justify-content-between align-items-center row"
                >
                  <h1 class="col-12 col-lg-10 m-0" id="afteritem">
                    Item of Works
                  </h1>

                  <div
                    class="col-12 m-0 selectedCont d-flex align-items-center justify-content-start"
                  >
                    <h2 class="m-0 p-0" id="selectedProject">
                      40ft Liquid Hydrogen Container
                    </h2>
                  </div>
                  <div class="col-12 mt-2">
                    <div class="jmc-search">
                      <i class="bx bx-search"></i>
                      <input
                        type="search"
                        id="searchItem"
                        class="form-control"
                        placeholder="Search item of works..."
                        aria-label="Search items of works"
                      />
                    </div>
                  </div>
                </div>
                <div class="table-container overflow-auto">
                  <table class="table table-striped">
                    <thead class="text-center sticky-top">
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Active</th>
                        <th>Option</th>
                      </tr>
                    </thead>
                    <tbody id="itemTable">
                      <tr class="text-center">
                        <td class="hoverItemNext">
                          <span class="itemPrio">1</span
                          ><span class="itemIcon"
                            ><i class="bx bxs-right-arrow fs-3 m-0 p-0"></i
                          ></span>
                        </td>
                        <td>W.O NO.221115</td>
                        <td>
                          <div class="form-check form-switch p-0">
                            <input
                              class="checkbox"
                              type="checkbox"
                              role="switch"
                              id="flexSwitchCheckChecked"
                            />
                          </div>
                        </td>
                        <td>
                          <button class="btn btn-warning" id="editItem-btn">
                            <i class="bx bx-edit fs-5"></i>
                          </button>
                          <button
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteItemModal"
                          >
                            <i class="bx bx-trash fs-5"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div class="jrd row m-0 d-none">
              <div class="page-title col-12 p-0 m-0">
                <h1 class="title ps-2 m-0">JMC</h1>
                <div
                  class="breadcrumbar text-start fs-5"
                  style="--bs-breadcrumb-divider: &quot;>&quot;"
                >
                  <ol class="breadcrumb m-0 mt-2">
                    <li class="breadcrumb-item">
                      <a
                        id="projectPage"
                        style="
                          color: #fc9842;
                          font-weight: 500;
                          text-decoration: none;
                          cursor: pointer;
                        "
                        >Project</a
                      >
                    </li>
                    <li class="breadcrumb-item text-light">
                      <a
                        id="itemPage"
                        style="
                          color: #fc9842;
                          font-weight: 500;
                          text-decoration: none;
                          cursor: pointer;
                        "
                        >Item of Works</a
                      >
                    </li>
                    <li class="breadcrumb-item active text-light">
                      Job Request Description
                    </li>
                  </ol>
                </div>
              </div>

              <div class="col-12 content position-relative my-3">
                <div
                  class="title p-3 d-flex justify-content-between align-items-center row"
                >
                  <h1 class="col-12 col-lg-10 m-0" id="afterjrd">
                    Job Request Description
                  </h1>

                  <div
                    class="col-12 m-0 selectedCont d-flex align-items-center justify-content-start"
                  >
                    <h2 class="m-0 p-0" id="selectedItem">W.O NO. 221115</h2>
                  </div>
                  <div class="col-12 mt-2">
                    <div class="jmc-search">
                      <i class="bx bx-search"></i>
                      <input
                        type="search"
                        id="searchJrd"
                        class="form-control"
                        placeholder="Search job request..."
                        aria-label="Search job request descriptions"
                      />
                    </div>
                  </div>
                </div>
                <div class="table-container overflow-auto">
                  <table class="table table-striped">
                    <thead class="text-center sticky-top">
                      <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>No. of Sheet</th>
                        <th>Paper Size</th>
                        <th>Drawing/Document Name</th>
                        <th>KHI Date</th>
                        <th>KHI in-Charge</th>
                        <th>KHI Deadline</th>
                        <th>KDT Deadline</th>
                        <th>Expected Manhour</th>
                        <th>KHI Preparing Manhour</th>
                        <th>Active</th>
                        <th>Option</th>
                      </tr>
                    </thead>
                    <tbody id="jrdTable">
                      <tr class="text-center">
                        <td>1</td>
                        <td>Modification</td>
                        <td>4</td>
                        <td>A2</td>
                        <td>
                          <input
                            type="date"
                            class="form-control"
                            id="dateSel"
                            required
                          />
                        </td>
                        <td>D. YOSHIMOTO</td>
                        <td>
                          <input
                            type="date"
                            class="form-control"
                            id="dateSel"
                            required
                          />
                        </td>
                        <td>
                          <input
                            type="date"
                            class="form-control"
                            id="dateSel"
                            required
                          />
                        </td>
                        <td>40</td>
                        <td>
                          <div class="form-check form-switch p-0">
                            <input
                              class="checkbox"
                              type="checkbox"
                              role="switch"
                              id="flexSwitchCheckChecked"
                            />
                          </div>
                        </td>
                        <td>
                          <button
                            type="button"
                            class="btn btn-warning"
                            id="editJrd-btn"
                          >
                            <i class="bx bx-edit fs-5"></i>
                          </button>
                          <button
                            type="button"
                            class="btn btn-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteJRDModal"
                          >
                            <i class="bx bx-trash fs-5"></i>
                          </button>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>

        <footer
          class="align-items-center text-lg-start fixed-bottom d-flex justify-content-end px-2"
          style="pointer-events: none"
        >
          <!-- Copyright -->
          <div class="p-0 p-md-2 footer-text">
            <i class="bx bx-copyright"></i>2023 Copyright:
            <a class="text-gray-700 text-decoration-none">KDTSys</a>
          </div>
          <!-- Copyright -->
        </footer>
      </div>
    </section>
    <div class="cs-loader">
      <div class="cs-loader-inner">
        <label>●</label>
        <label>●</label>
        <label>●</label>
        <label>●</label>
        <label>●</label>
        <label>●</label>
      </div>
    </div>
  </body>
</html>
