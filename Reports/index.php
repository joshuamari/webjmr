<?php
require_once __DIR__ . '/lib/assets.php';
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Reports</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="<?= asset_url('css/bootstrap.min.css') ?>" />
    <link rel="stylesheet" type="text/css" href="<?= asset_url('css/font-awesome.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('css/reports.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('css/boxicons.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('../tailwindcss/output.css') ?>" />
    <script src="<?= asset_url('js/jquery.js') ?>"></script>
    <script src="<?= asset_url('js/jquery.inview.min.js') ?>"></script>
    <script src="<?= asset_url('js/bootstrap.min.js') ?>"></script>
    <script src="<?= asset_url('js/reports.js') ?>"></script>
    <link rel="stylesheet" href="<?= asset_url('../css/whats-new.css') ?>" />
    <link rel="stylesheet" href="<?= asset_url('../css/sidebar-logo.css') ?>" />
    <script src="<?= asset_url('../js/release-history.js') ?>" data-notes="<?= asset_url('../data/whats-new.json') ?>"></script>
    <script src="<?= asset_url('../js/whats-new.js') ?>"></script>
  </head>
  <body>
    <div class="sidebar close fixed-top">
      <div
        class="position-relative d-flex justify-content-between align-items-center"
      >
        <a
          class="row-cols-12 logo-details"
          style="text-decoration: none"
          href="#"
        >
          <div
            class="d-flex justify-content-center align-items-center"
            style="line-height: 50px; min-width: 78px; height: 50px"
          >
            <img src="<?= asset_url('../images/logo.png') ?>" alt="Web JMR" />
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
            <a class="row-cols-12" href="../JMC">
              <i class="bx bx-briefcase"></i>
              <span class="link_name col-9">JMC</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name" href="../JMC">Job Manhour Category</a></li>
          </ul>
        </li>
        <li id="repLink">
          <div class="iocn-link">
            <a class="row-cols-12 ey">
              <i class="bx bxs-report"></i>
              <span class="link_name col-9">Reports</span>
            </a>
          </div>
          <ul class="sub-menu">
            <li><a class="link_name">Reports</a></li>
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
        <!-- <li class="mt-auto">
              <div class="iocn-link">
                  <a class="row-cols-12 ey">
                    <i class='bx bxs-home' ></i>
                      <span class="link_name col-9">KDT PORTAL</span>
                  </a>
      
              </div>
              <ul class="sub-menu">
                <li><a class="link_name">KDT PORTAL</a></li>
            </ul>
          </li> -->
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

      <div class="home-content position-relative p-0 m-0 row" id="home-content">
        <div class="page-title col-12 px-3 pb-3 mt-3">
          <h2 class="title ps-2 m-0">Reports</h2>
        </div>
        <div class="content position-relative py-5">
          <div id="cardsContainer" class="d-grid gap-4 w-100">
            <div class="card">
              <a
                href="./MHReport/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center aspect-square"
                  >
                    <i class="bx bx-hourglass fs-3"></i>
                  </div>
                  <h5
                    class="card-text text-center p-3 mb-3 m-0 fs-4 fw-semibold"
                  >
                    Man-Hour Report
                  </h5>
                  <p class="back-text">MHREPORT</p>
                </div>
              </a>
            </div>
            <?php if (false) : // Hidden until Manhour Category Report is released. ?>
            <div class="card">
              <a
                href="/web-jmr/reports/manhour-overtime"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center aspect-square"
                  >
                    <i class="bx bx-category fs-3"></i>
                  </div>
                  <h5
                    class="card-text text-center p-3 mb-3 m-0 fs-4 fw-semibold"
                  >
                    Manhour Category Report
                  </h5>
                  <p class="back-text">MHCAT</p>
                </div>
              </a>
            </div>
            <?php endif; ?>
            <div class="card">
              <a
                href="./RDReport/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center aspect-square"
                  >
                    <i class="bx bx-atom fs-3"></i>
                  </div>
                  <h5
                    class="card-text text-center p-3 mb-3 m-0 fs-4 fw-semibold"
                  >
                    R&amp;D Manhour Report
                  </h5>
                  <p class="back-text">RDREPORT</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./KDTWideReport/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center aspect-square"
                  >
                    <i class="bx bx-chalkboard fs-3"></i>
                  </div>
                  <h5
                    class="card-text text-center p-3 mb-3 m-0 fs-4 fw-semibold"
                  >
                    KDT Wide Training Report
                  </h5>
                  <p class="back-text">KDTWIDE</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./MonthlyStandard/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center"
                  >
                    <i class="bx bx-calendar fs-3"></i>
                  </div>
                  <h5 class="card-text text-center p-3 mb-3 fs-4 fw-semibold">
                    Monthly Standard Report
                  </h5>
                  <p class="back-text">MSREPORT</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./CarelessMistake/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center"
                  >
                    <i class="bx bx-task-x fs-3"></i>
                  </div>
                  <h5 class="card-text text-center p-3 mb-3 fs-4 fw-semibold">
                    Careless Mistake Report
                  </h5>
                  <p class="back-text">CMREPORT</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./DMR/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center"
                  >
                    <i class="bx bx-line-chart fs-3"></i>
                  </div>
                  <h5 class="card-text text-center p-3 mb-3 fs-4 fw-semibold">
                    Drawing Monitoring Report
                  </h5>
                  <p class="back-text">DMR</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./IndividualReport/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center"
                  >
                    <i class="bx bx-spreadsheet fs-3"></i>
                  </div>
                  <h5 class="card-text text-center p-3 mb-3 fs-4 fw-semibold">
                    Monthly Individual Report
                  </h5>
                  <p class="back-text">MIR</p>
                </div>
              </a>
            </div>
            <div class="card">
              <a
                href="./AccountingReport/"
                class="text-dark"
                style="text-decoration: none; height: 100%"
              >
                <div class="card-body h-100">
                  <div
                    class="icon d-flex align-items-center justify-content-center"
                  >
                    <i class="bx bx-calculator fs-3"></i>
                  </div>
                  <h5 class="card-text text-center p-3 mb-3 fs-4 fw-semibold">
                    Accounting Report
                  </h5>
                  <p class="back-text">ACCOUNTING</p>
                </div>
              </a>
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
