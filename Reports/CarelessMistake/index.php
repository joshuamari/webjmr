<?php
function cmr_asset(string $relativePath): string
{
    $fullPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    $realPath = realpath($fullPath);
    $safe = htmlspecialchars($relativePath, ENT_QUOTES, 'UTF-8');

    if ($realPath === false || !is_file($realPath)) {
        return $safe;
    }

    return $safe . '?v=' . date('YmdHis', filemtime($realPath));
}
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Careless Mistakes Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta charset="UTF-8" />
    <link
      rel="stylesheet"
      href="<?= cmr_asset('css/bootstrap.min.css') ?>"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" type="text/css" href="<?= cmr_asset('css/font-awesome.css') ?>" />
    <link rel="stylesheet" href="<?= cmr_asset('css/careless.css') ?>" />
    <link rel="stylesheet" href="<?= cmr_asset('css/boxicons.css') ?>" />
    <link rel="stylesheet" href="<?= cmr_asset('../../tailwindcss/output.css') ?>" />

    <script src="<?= cmr_asset('js/jquery.js') ?>"></script>
    <script src="<?= cmr_asset('js/jquery.inview.min.js') ?>"></script>
    <script src="<?= cmr_asset('js/bootstrap.min.js') ?>"></script>
    <script src="<?= cmr_asset('js/tableToExcel.js') ?>"></script>
    <script src="<?= cmr_asset('js/careless.js') ?>"></script>
  </head>

  <!-- #region modal -->
  <div
    class="modal fade"
    id="exportModal"
    data-bs-backdrop="static"
    data-bs-keyboard="false"
    tabindex="-1"
    aria-labelledby="staticBackdropLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="staticBackdropLabel">
            Export to Excel
          </h1>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body pt-4 pb-5">
          <h5>Which table type you want to export?</h5>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" id="totAll">
            Group total with all members
          </button>
          <button type="button" class="btn btn-O" id="totOnly">
            Group total only
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- #endregion modal-->

  <body>
    <div class="home-content position-relative">
      <div class="title xPrint">
        <h1>Careless Mistakes Report</h1>

        <div class="d-flex justify-content-between align-items-center">
          <a href="../" class="backbtn">
            <i class="bx bx-left-arrow-alt fs-5"></i>
            <h5 style="font-weight: 400; font-size: 17px">Back to Reports</h5>
          </a>
          <div class="right pe-2 pe-lg-0 d-flex">
            <button
              id="btnPrint"
              class="xPrint btn btn-primary"
              style="background-color: #395dc7"
            >
              PRINT
            </button>
            <button id="btnExport" class="xPrint btn btn-success">
              EXPORT
            </button>
          </div>
        </div>
      </div>
      <div class="content flex-column flex-md-row">
        <div class="left col-md-3 col-lg-2 col-12 p-3 px-lg-4 h-auto h-md-100">
          <div class="form-floating col-12 mb-2">
            <input type="date" id="startSel" class="form-control" />
            <label for="startSel">Select Start Date</label>
          </div>
          <div class="form-floating col-12 mb-2" id="error_message"></div>
          <div class="form-floating col-12 mb-2">
            <input type="date" id="endSel" class="form-control" />
            <label for="endSel">Select End Date</label>
          </div>
          <div class="form-floating col-12 mb-2" id="error_message2"></div>
          <div class="col-12 mt-2">
            <div class="form-check form-switch p-0 d-flex">
              <input
                type="checkbox"
                role="switch"
                class="checkbox"
                name="checkbox"
              />
              <div class="d-flex align-items-center">
                <p class="m-0 ps-3">Orig group only</p>
              </div>
            </div>
          </div>
          <div class="col-12 d-flex flex-column">
            <h4 class="mb-1 mt-2">Select BU</h4>
            <div
              id="buSel"
              class="buSelection w-100 mb-4 d-flex flex-column gap-2"
            >
              <button class="btn btn-secondary">SYS</button>
              <button class="btn btn-secondary">ana</button>
              <button class="btn btn-secondary">it</button>
            </div>

            <button class="btn btn-secondary bus selAll">Select All</button>
          </div>
        </div>

        <div class="d-none tablecont col-md-9 col-lg-10 col-12 p-3 px-lg-4">
          <div class="mainTable overflow-auto">
            <table id="cmrTable" class="table table-hover w-100">
              <thead class="sticky-top">
                <tr data-fill-color="b6f9a1" class="heady">
                  <th
                    rowspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    BU
                  </th>
                  <th
                    rowspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Total Hours
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    New
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Kmod
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Mkdt
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Mkhi
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Chk
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Cal
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Doc
                  </th>
                  <th
                    colspan="2"
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Other
                  </th>
                </tr>
                <tr class="heady">
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    Hours
                  </th>
                  <th
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-fill-color="bbffbc"
                  >
                    %
                  </th>
                </tr>
              </thead>
              <tbody id="cmrBody">
                <!-- <tr class="bu" id="bu1">
                  <td>BU1</td>
                  <td>80</td>
                  <td>20</td>
                  <td>25%</td>
                  <td>20</td>
                  <td>25%</td>
                  <td>20</td>
                  <td>25%</td>
                  <td>20</td>
                  <td>25%</td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr class="collapse bu1 show">
                  <td>Employee A</td>
                  <td>40</td>
                  <td>20</td>
                  <td>50%</td>
                  <td></td>
                  <td></td>
                  <td>20</td>
                  <td>50%</td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr>
                <tr class="collapse bu1 show">
                  <td>Employee B</td>
                  <td>40</td>
                  <td></td>
                  <td></td>
                  <td>20</td>
                  <td>50%</td>
                  <td></td>
                  <td></td>
                  <td>20</td>
                  <td>50%</td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                  <td></td>
                </tr> -->

                <tr id="totalRow" class="total ent">
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000 "
                    data-f-color="FF0000"
                  >
                    TOTAL
                  </td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="towtal"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="New"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="New"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Kmod"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Kmod"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Mkdt"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Mkdt"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Mkhi"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Mkhi"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Chk"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Chk"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Cal"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Cal"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Doc"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Doc"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="hrs"
                    tow="Other"
                  ></td>
                  <td
                    data-f-name="Arial"
                    data-f-sz="9"
                    data-f-bold="true"
                    data-a-h="center"
                    data-a-v="middle"
                    data-b-a-s="thin"
                    data-b-a-c="000000"
                    data-f-color="FF0000"
                    class="prc"
                    data-t="n"
                    data-num-fmt="0.0%"
                    tow="Other"
                  ></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div
          class="noShow d-flex justify-content-center col-md-9 col-lg-10 col-12 align-items-center h-100"
        >
          <div class="p-4 rounded-4">Please select date range</div>
        </div>
      </div>
    </div>
  </body>
</html>
