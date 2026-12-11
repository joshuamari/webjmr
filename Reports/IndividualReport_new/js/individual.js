//#region GLOBALS
const rootFolder = `//${document.location.hostname}`;
var empDetails = [];
var chkrs = [];
var mmbrs = [];
var crtime = [];
var holidays = [];
var selClmns = [];
var tokens = [];
const monthNames = [
  "January",
  "February",
  "March",
  "April",
  "May",
  "June",
  "July",
  "August",
  "September",
  "October",
  "November",
  "December",
];
//#endregion
checkLogin()
  .then((emp_deets) => {
    empDetails = emp_deets;
    $(document).ready(function () {
      setCurrentMonth();

      Promise.all([
        getGroups(),
        getLocations(),
        getCoretime(),
        getHolidays(),
      ]).then(([grps, locs, cores, holidates]) => {
        holidays = holidates;
        crtime = cores;
        fillCoretime(crtime);
        createGroupSelection(grps);
        createLocationSelection(locs);
        $("#idGroup").val(empDetails["empGroup"]);

        Promise.all([getMembers(), getCheckers()])
          .then(([members, checkers]) => {
            chkrs = checkers;
            mmbrs = members;
            createMembers(mmbrs);

            $("#idEmp option[emp-id='" + empDetails["empNum"] + "']").prop(
              "selected",
              true,
            );
            createCheckers(chkrs);
            setViewer();

            getReportData()
              .then((repdata) => {
                createTable(repdata);
              })
              .catch((error) => {
                alert(error);
              });
          })
          .catch((error) => {
            alert(`${error}`);
          });
      });
    });
  })
  .catch((error) => {
    alert(error);
    window.location.href = `${rootFolder}/KDTPortalLogin`;
  });

const { jsPDF } = globalThis.jspdf;
//#region BINDS
$(document).on("click", "#excel", function () {
  saveToExcel();
});
$(document).on("click", "#save", function () {
  if ($("#khiName").val().trim() === "") {
    $("#khiBy").text("");
  }
  if ($("#khiPos").val().trim() === "") {
    $("#viewKhiPos").text("");
  }

  $("#descriptionList").removeClass("open");
  saveToPDF();
  if ($("#doNotShowAgain").is(":checked")) {
    const oneDayInMillis = 24 * 60 * 60 * 1000; // 1 day in milliseconds
    const currentDate = new Date().getTime();
    const tomorrow = currentDate + oneDayInMillis;

    // Store the 'Do not show again' preference and the expiration time in localStorage
    localStorage.setItem("doNotShowAgain", "true");
    localStorage.setItem("doNotShowAgainExpiration", tomorrow);
  }

  // Close the modal after handling 'Do not show again' preference
  $("#reminderModal .close").click();
  if ($("#khiName").val().trim() === "") {
    $("#khiBy").text("(KHI Representative)");
    $("#viewKhiPos").text("(Designation)");
  }
  if ($("#khiPos").val().trim() === "") {
    $("#viewKhiPos").text("(Designation)");
  }
});
$(document).on("click", ".remind", function () {
  const storedValue = localStorage.getItem("doNotShowAgain");

  const expirationTime = localStorage.getItem("doNotShowAgainExpiration");
  const currentDate = new Date().getTime();
  // Check if 'Do not show again' preference is set and has not expired
  if (
    !(storedValue === "true" && expirationTime && currentDate < expirationTime)
  ) {
    $("#reminderModal").modal("show"); // Show the modal
  } else {
    // Continue with your process without showing the modal
    // Add your process logic here
    console.log("Modal is not shown for the remainder of the day");
    $("#save").click();
  }
});
$(document).on("click", "#sheetPrev", function () {
  showSheet(currentSheetIndex() - 1);
});
$(document).on("click", "#sheetNext", function () {
  showSheet(currentSheetIndex() + 1);
});
$(document).on("click", "#btnPrint", function () {
  // html2canvas($("#toPrint")[0], { scale: 1.2 }).then((canvas) => {
  //   var printWindow = window.open("", "", "width=900, height=800");
  //   printWindow.document.open();
  //   printWindow.document.write(
  //     "<html><head><title>Monthly Individual Report</title></head><body>"
  //   );
  //   printWindow.document.write(
  //     "<img src='" + canvas.toDataURL("image/png") + "' />"
  //   );
  //   printWindow.document.write("</body></html>");
  //   printWindow.document.close();
  //   // Wait for the image to load before calling print()
  //   var image = printWindow.document.querySelector("img");
  //   image.onload = function () {
  //     printWindow.print();
  //     printWindow.close();
  //   };
  // });
});
$(document).on("click", "#descriptionList, #buicList", function (event) {
  event.stopPropagation();
  const opening = !$(this).hasClass("open");
  $("#descriptionList, #buicList").removeClass("open");
  if (opening) $(this).addClass("open");
  $(this).blur();
});
$(document).on("click", "body", function (event) {
  if (
    !$("#selCol").is(event.target) &&
    $("#selCol").has(event.target).length === 0 &&
    !$("#buicFilter").is(event.target) &&
    $("#buicFilter").has(event.target).length === 0
  ) {
    $("#descriptionList, #buicList").removeClass("open");
  }
});
$(document).on("click", "#selCol .item", function () {
  $(this).toggleClass("checked");

  countCheck();
  getReportData()
    .then((repdata) => {
      createTable(repdata);
      addToke();
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("click", "#buicFilter .item", function (event) {
  event.stopPropagation();
  buicTouched = true;
  const choice = $(this).attr("data-buic");
  if (choice === "all") {
    $("#buicFilter .item").removeClass("checked");
    $(this).addClass("checked");
  } else {
    $("#buicFilter .item[data-buic='all']").removeClass("checked");
    $(this).toggleClass("checked");
  }
  updateBuicButton();
  showBuicReport();
});
$(document).on("change", "#idGroup", function () {
  tokens = [];
  setViewerGroup();
  clearViewer();
  Promise.all([getMembers(), getCheckers()])
    .then(([members, checkers]) => {
      chkrs = checkers;
      mmbrs = members;
      createMembers(mmbrs);
      createCheckers(chkrs);
      getReportData()
        .then((repdata) => {
          createTable(repdata);
        })
        .catch((error) => {
          alert(error);
        });
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#idMonth", function () {
  tokens = [];
  setViewerDate();
  Promise.all([getMembers(), getCheckers(), getCoretime(), getHolidays()])
    .then(([members, checkers, cores, holidates]) => {
      holidays = holidates;
      crtime = cores;
      chkrs = checkers;
      mmbrs = members;
      createMembers(mmbrs);
      createCheckers(chkrs);
      fillCoretime(crtime);
      getReportData()
        .then((repdata) => {
          createTable(repdata);
        })
        .catch((error) => {
          alert(error);
        });
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#idLoc", function () {
  tokens = [];
  checkLoc();
  setViewerLoc();
  Promise.all([getCoretime(), getHolidays()])
    .then(([cores, holidates]) => {
      holidays = holidates;
      crtime = cores;
      fillCoretime(crtime);
      getReportData()
        .then((repdata) => {
          // console.log('here')
          createTable(repdata);
        })
        .catch((error) => {
          alert(error);
        });
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#idEmp", function () {
  setViewerName();

  setPreparedBy();
  getReportData()
    .then((repdata) => {
      createTable(repdata);
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#idChecker", function () {
  setCheckedBy();
});
$(document).on("change", "#idApprover", function () {
  setApprovedBy();
});
$(document).on("input", "#khiName , #khiPos", function () {
  setKhiRep();
});
$(document).on("input", "#tokenRate", function () {
  var token = $(this).val();
  $("#invToken").text(token);
  totalCost();
});
$(document).on("input", "#unitRate", function () {
  var unit = $(this).val();
  $("#invUnit").text(unit);
  totalCost();
});
$(document).on("click", ".toke", function () {
  countToken();
});
$(document).on("click", "#totOnly", function () {
  changeCoretime();
  getReportData()
    .then((repdata) => {
      createTable(repdata);
    })
    .catch((error) => {
      alert(error);
    });
  $(".btn-close").click();
});
$(document).on("change", "#excludeLeave", function () {
  if (!latestRepdata) return;
  createTable(filterByBuic(latestRepdata, selectedBuics()));
});
$(document).on("change", "#singleRowDesc", function () {
  if (!latestRepdata) return;
  createTable(filterByBuic(latestRepdata, selectedBuics()));
});
$(document).on("change", "#excludePIC", function () {
  getReportData()
    .then((repdata) => {
      createTable(repdata);
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#excludeKDT, #includeOGP", function () {
  getReportData()
    .then((repdata) => {
      createTable(repdata);
      // countToken();
      // $("#checkAllTokens").prop("checked", false);
    })
    .catch((error) => {
      alert(error);
    });
});
$(document).on("change", "#withTokens", function () {
  tokens = [];
  getReportData()
    .then((repdata) => {
      createTable(repdata);
      // countToken();
      $("#checkAllTokens").click();
    })
    .catch((error) => {
      alert(error);
    });
  if (!$(this).prop("checked")) {
    $("#checkAllTokens").prop("checked", false);
  }
});
$(document).on("change", "#checkAllTokens", function () {
  $(".custom-checkbox").removeClass("checked");
  if ($(this).prop("checked")) {
    $(".custom-checkbox").addClass("checked");
  }
  countToken();
});
$(document).on("click", "#howttoToken", function () {
  $("#tokenInstruction").removeClass("visually-hidden");
});
$(document).on("click", "#bgInstruction", function () {
  console.log("boom");
  $("#tokenInstruction").addClass("visually-hidden");
});
$(document).on("click", "#howttoBuic", function () {
  $("#buicInstruction").removeClass("visually-hidden");
});
$(document).on("click", "#bgBuicInstruction", function () {
  $("#buicInstruction").addClass("visually-hidden");
});
var optionalGuides = [
  {
    title: "Exclude KDT Indirect",
    text: "- Hides all projects that are considered KDT Indirects.",
    video: "./images/KDT_Indirect.mp4",
  },
  {
    title: "Exclude PIC Column",
    text: "- Hides the Person In-Charge column.",
    video: "./images/PIC_Col.mp4",
  },
  {
    title: "Exclude Leave",
    text: "- Hides leave rows. AM and PM still set the time in. A whole-day leave shows dashes.",
    video: "./images/Excl_Leave.mp4",
  },
  {
    title: "Include OGP",
    text: "- Includes projects logged under other groups.",
    video: "./images/Inc_OGP.mp4",
  },
  {
    title: "Single Row Description",
    text: "- Reverts the multi-level display of each projects per day to the single-row display from the old individual report",
    video: "./images/Single_Row_Desc.mp4",
  },
];
var optionalGuideIndex = 0;
function showOptionalGuide() {
  var guide = optionalGuides[optionalGuideIndex];
  $("#optionalGuideText")
    .empty()
    .append($("<span>").addClass("fw-bold").text(guide.title))
    .append(document.createTextNode(" " + guide.text));
  var video = document.getElementById("optionalGuideVideo");
  if (!video) return;
  var src = guide.video || "./images/toke.mp4";
  if (video.dataset.guideSrc !== src) {
    video.dataset.guideSrc = src;
    video.src = src;
  }
  video.play();
}
$(document).on("click", "#howttoOptional", function (event) {
  event.stopPropagation();
  optionalGuideIndex = 0;
  showOptionalGuide();
  $("#optionalInstruction").removeClass("visually-hidden");
});
$(document).on("click", "#optionalGuidePrev", function (event) {
  event.stopPropagation();
  optionalGuideIndex =
    (optionalGuideIndex - 1 + optionalGuides.length) % optionalGuides.length;
  showOptionalGuide();
});
$(document).on("click", "#optionalGuideNext", function (event) {
  event.stopPropagation();
  optionalGuideIndex = (optionalGuideIndex + 1) % optionalGuides.length;
  showOptionalGuide();
});
$(document).on("click", "#bgOptionalInstruction", function () {
  $("#optionalInstruction").addClass("visually-hidden");
});
$(document).on("input", ".cts", function () {
  var startValue = $(this).val();
  var endValue = $(this).closest(".row").find(".cte").val();
  if (!valiDate(startValue, endValue)) {
    $(this).val($(this).data("prevValue"));
  } else {
    $(this).data("prevValue", startValue);
  }
});
$(document).on("input", ".cte", function () {
  var endValue = $(this).val();
  var startValue = $(this).closest(".row").find(".cts").val();
  if (!valiDate(startValue, endValue)) {
    $(this).val($(this).data("prevValue"));
  } else {
    $(this).data("prevValue", endValue);
  }
});
//#endregion

//#region FUNCTIONS
function dateOfRow(row) {
  var current = $(row);
  while (current.length && !current.children("td[rowspan]").length) {
    current = current.prev("tr");
  }
  return $.trim(current.children("td[rowspan]").first().text());
}
function tokenPlace(row) {
  var current = $(row);
  var date = dateOfRow(current);
  var nth = 0;
  current.prevAll("tr").each(function () {
    if (dateOfRow(this) === date && $(this).find(".toke").length) nth++;
  });
  return { date: date, nth: nth };
}
function countToken() {
  tokens = [];
  $(".toke.checked").each(function () {
    var place = tokenPlace($(this).closest("tr"));
    if (place.date) tokens.push(place);
  });
  var count = $(".toke.checked").length;
  $("#invDays").text(count);
  isAllTokeChecked();
  totalCost();
}
function excludeLeaveRows(entries) {
  if (!$("#excludeLeave").prop("checked") || !entries || !entries[0])
    return entries;
  var wholeDay = false;
  var kept = [];
  entries.forEach(function (entry) {
    if (!entry) return;
    if (entry.leave) {
      if (entry.leave === "whole") wholeDay = true;
      return;
    }
    kept.push(entry);
  });
  if (kept.length) return kept;
  if (!wholeDay) return [null];
  return [
    {
      desc: "- - - - -",
      hours: "-",
      ot: " ",
      order: "",
      khic: "",
      start: "-",
      end: "-",
    },
  ];
}
function dropKdtLeaveRows(entries) {
  if (!$("#excludeKDT").prop("checked") || !entries || !entries[0])
    return entries;
  var kept = entries.filter(function (entry) {
    return entry && !entry.leave;
  });
  return kept.length ? kept : [null];
}
function combineDayEntries(entries) {
  if (!$("#singleRowDesc").prop("checked") || !entries || !entries[0])
    return entries;
  var descs = [];
  var hours = 0;
  var ot = 0;
  var hasHours = false;
  var hourMark = false;
  var order = "";
  var khic = "";
  entries.forEach(function (entry) {
    if (!entry) return;
    if (entry.desc) descs.push(entry.desc);
    if (entry.hours === "-") hourMark = true;
    var entryHours = parseFloat(entry.hours);
    if (!isNaN(entryHours)) {
      hours += entryHours;
      hasHours = true;
    }
    var entryOt = parseFloat(entry.ot);
    if (!isNaN(entryOt)) ot += entryOt;
    if (!order && entry.order) order = entry.order;
    if (!khic && entry.khic) khic = entry.khic;
  });
  return [
    {
      desc: descs.join(" | "),
      hours: hasHours ? hours : hourMark ? "-" : " ",
      ot: hasHours ? ot : " ",
      order: order,
      khic: khic,
      start: entries[0].start,
      end: entries[0].end,
    },
  ];
}
function createTable(repdata) {
  var keptTokens = tokens.slice();
  $("#toPrint").removeClass("is-hidden");
  $("#sheetPager").addClass("d-none");
  $("#appendHere").append($("#appendBefore"));
  $("#toPrint").append($(".tokenTable, .signature, .sheet-footer"));
  $(".extra-page").remove();

  var mo = $("#idMonth").val();
  var yr = parseInt(mo.split("-")[0]);
  var moIndex = parseInt(mo.split("-")[1]) - 1;
  var str = "";
  var grp = $("#idGroup").val();
  var daysInMonth = new Date(yr, moIndex + 1, 0).getDate();
  var tokenChecked = $("#withTokens").prop("checked");
  var hidePic = $("#excludePIC").prop("checked");
  var picHeader = hidePic
    ? ""
    : `<th rowspan="2" class="last pic" style="width:146px ">PERSON IN-CHARGE</th>`;
  var specialHeader = `<th class="sm" rowspan="2">DATE</th>
  <th colspan="2">TIME</th>
  <th class="sm break" rowspan="2">MAN HOUR</th>
  <th class="sm break" rowspan="2">OVER TIME</th>
  <th rowspan="2" class="jn" style="width:146px" >JOB NUMBER</th>
  <th rowspan="2" class="des">DESCRIPTION</th>
  <th class="sm break invop${hidePic ? " last" : ""}" rowspan="2"style="width:40px ">INV. OP.</th>
  ${picHeader}`;
  var commonHeader = `<th class="sm" rowspan="2">DATE</th>
  <th colspan="2">TIME</th>
  <th class="sm break" rowspan="2">MAN HOUR</th>
  <th class="sm break" rowspan="2">OVER TIME</th>
  <th class="des${hidePic ? " last" : ""}" rowspan="2">DESCRIPTION</th>
  ${hidePic ? "" : `<th rowspan="2" class="pic" class="last">PERSON IN-CHARGE</th>`}`;

  var groupHeaders = tokenChecked === true ? specialHeader : commonHeader;
  var notesSpan = hidePic && !tokenChecked ? 1 : 2;
  $("#notes").attr("colspan", notesSpan);
  $("#appendBefore .nan").css(
    "display",
    notesSpan === 1 ? "none" : "table-cell",
  );
  $("#notes").css({
    "text-align": notesSpan === 1 ? "right" : "left",
    "padding-right": notesSpan === 1 ? "5px" : "0",
  });
  $(".table-cont table thead tr:first-of-type").empty();
  $(".table-cont table thead tr:first-of-type").html(groupHeaders);
  //#region LUMA
  // for (var x = 1; x <= 31; x++) {
  //   var date = new Date(yr, moIndex, x);
  //   var specialTr = `<tr${
  //     date.getDay() === 0 || date.getDay() === 6 ? ' class="weekend"' : ""
  //   }>
  //       <td>${(x < 10 ? "0" : "") + x}</td>
  //       <td>7:00</td>
  //       <td>16:00</td>
  //       <td>8</td>
  //       <td></td>
  //     <td></td>
  //       <td>kdtKeisoSupport</td>
  //       <td><svg class="custom-checkbox toke" viewBox="0 0 24 24" onclick="toggleCheckbox(this)"><circle class="circle" cx="12" cy="12" r="11" stroke="#333" fill="none"/></svg></td>

  //       <td>SHIRAkAWA Kenji</td>
  //     </tr>`;
  //   var commonTr = `<tr${
  //     date.getDay() === 0 || date.getDay() === 6 ? ' class="weekend"' : ""
  //   }>
  //         <td>${(x < 10 ? "0" : "") + x}</td>
  //         <td>7:00</td>
  //         <td>16:00</td>
  //         <td>8</td>

  //       <td></td>
  //         <td>kdtKeisoSupport</td>

  //         <td>SHIRAkAWA Kenji</td>
  //       </tr>`;
  //   var emptySpecialTr = `<tr${
  //     date.getDay() === 0 || date.getDay() === 6 ? ' class="weekend"' : ""
  //   }>
  //           <td></td>
  //           <td></td>
  //           <td></td>
  //           <td></td>
  //           <td></td>
  //           <td></td>
  //           <td></td>
  //           <td ></td>
  //           <td ></td>
  //         </tr>`;
  //   var emptyTr = `<tr${
  //     date.getDay() === 0 || date.getDay() === 6 ? ' class="weekend"' : ""
  //   }>
  //             <td></td>
  //             <td></td>
  //             <td></td>
  //             <td></td>

  //             <td></td>
  //           <td></td>
  //             <td></td>
  //           </tr>`;

  //   if (x <= daysInMonth) {
  //     grp === "MPM" ? (str += specialTr) : (str += commonTr);
  //   } else {
  //     grp === "MPM" ? (str += emptySpecialTr) : (str += emptyTr);
  //     // For days beyond the month's last day, add a row with an empty day
  //   }
  // }
  // $(".table-cont table tbody tr:not(#appendBefore)").remove();
  // $("#appendBefore").before(str);
  // calculateTotalHours();
  //#endregion
  //#region BAGO

  var dayTr = ``;
  for (var x = 1; x <= 31; x++) {
    const key = x.toString().padStart(2, "0");
    const isHoliday = holidays.includes(x) ? "weekend" : "";
    var timeIn = "";
    var timeOut = "";
    var manHour = "";
    var overtime = "";
    var description = "";
    var pic = "";
    var jobNum = "";
    const invop = `<svg class="custom-checkbox toke" viewBox="0 0 24 24" onclick="toggleCheckbox(this)"><circle class="circle" cx="12" cy="12" r="11" stroke="#333" fill="none"/></svg>`;
    var jobMPM = "";
    var invopMPM = "";
    // if (repdata) {
    //   console.log("DATA?: ", repdata);
    //   if (repdata.hasOwnProperty(key)) {
    //     timeIn = repdata[key].start !== undefined ? repdata[key].start : "";
    //     timeOut = repdata[key].end !== undefined ? repdata[key].end : "";
    //     description = repdata[key].desc !== undefined ? repdata[key].desc : "";
    //     overtime = repdata[key].ot !== undefined ? repdata[key].ot : "";
    //     manHour = repdata[key].hours !== undefined ? repdata[key].hours : "";
    //     pic = repdata[key].khic !== undefined ? repdata[key].khic : "";
    //     jobNum = repdata[key].order !== undefined ? repdata[key].order : "";
    //     jobMPM = tokenChecked === true ? `<td class="jn">${jobNum}</td>` : "";
    //   }
    //   var jobMPM = tokenChecked === true ? `<td class="jn">${jobNum}</td>` : "";
    //   var invopMPM =
    //     tokenChecked === true
    //       ? `<td class="invop">${manHour ? invop : ""}</td>`
    //       : "";
    // }

    // dayTr += `<tr class='${isHoliday}'>
    // <td>${(x < 10 ? "0" : "") + (x <= daysInMonth ? x : "")}</td>
    // <td>${timeIn}</td>
    // <td>${timeOut}</td>
    // <td>${manHour}</td>
    // <td>${overtime}</td>
    // ${jobMPM}
    // <td class="des text-start">${description}</td>
    // ${invopMPM}
    // <td class="pic">${pic}</td>
    // </tr>`;

    const entries =
      repdata && repdata[key] && repdata[key].length ? repdata[key] : [null];
    applyDayClock(entries);
    const rows = combineDayEntries(dropKdtLeaveRows(excludeLeaveRows(entries)));
    const span = rows.length;

    rows.forEach((entry, index) => {
      const cellText = (value) => (value == null || value === "" ? " " : value);
      const manHour = cellText(entry && entry.hours);
      const overtime = cellText(entry && entry.ot);
      const description = entry && entry.desc ? entry.desc : "";
      const pic = entry && entry.khic ? entry.khic : "";
      const jobNum = entry && entry.order ? entry.order : "";
      const dateLabel = (x < 10 ? "0" : "") + (x <= daysInMonth ? x : "");
      const dateCell =
        index === 0
          ? `<td rowspan="${span}" style="vertical-align:middle">${dateLabel}</td>`
          : "";
      const timeCells =
        index === 0
          ? `<td rowspan="${span}" style="vertical-align:middle">${cellText(entry && entry.start)}</td>
            <td rowspan="${span}" style="vertical-align:middle">${cellText(entry && entry.end)}</td>`
          : "";
      const jobMPM =
        tokenChecked === true ? `<td class="jn">${jobNum}</td>` : "";
      const invopMPM =
        tokenChecked === true
          ? `<td class="invop">${isNaN(parseFloat(manHour)) ? "" : invop}</td>`
          : "";
      const picCell = hidePic ? "" : `<td class="pic">${pic}</td>`;

      dayTr += `<tr class="${isHoliday}">
        ${dateCell}
        ${timeCells}
        <td class="mh">${manHour}</td>
        <td class="ot">${overtime}</td>
        ${jobMPM}
        <td class="des text-start"><div class="des-text">${description}</div></td>
        ${invopMPM}
        ${picCell}
      </tr>`;
    });
    $(".table-cont table tbody tr:not(#appendBefore)").remove();
    $("#appendBefore").before(dayTr);

    if (tokenChecked === true) {
      $(".token").removeClass("d-none");
      $(".tokenTable").removeClass("d-none");
      $(".signature").css("margin-top", "18px");
      $("td,th, table tbody tr, table thead tr").css("height", "17px ");
      // $(".table-cont").css("height", "581px ");
      $("th.des, td.des").css({
        width: "147px",
        "max-width": "147px",
        overflow: "hidden",
      });
      $("td.des .des-text").css("max-width", "147px");
      $("th.jn, td.jn").css({
        width: "146px",
        "max-width": "146px",
        overflow: "hidden",
      });
      $("th.pic, td.pic").css({
        width: "146px",
        "max-width": "146px",
        overflow: "hidden",
      });
    } else {
      $(".token").addClass("d-none");
      $(".tokenTable").addClass("d-none");
      $(".signature").css("margin-top", "35px");
      $("td,th, table tbody tr, table thead tr").css("height", "18px ");
      // $(".table-cont").css("height", "615px ");
      var desWidth = hidePic ? "465px" : "330px";
      $("th.des, td.des").css({
        width: desWidth,
        "max-width": desWidth,
        overflow: "hidden",
      });
      $("td.des .des-text").css("max-width", desWidth);
      $("th.pic, td.pic").css({
        width: "135px",
        "max-width": "135px",
        overflow: "hidden",
      });
    }
  }
  //#endregion
  tokens = keptTokens;
  addToke();
  countToken();
  calculateTotalHours();
  paginateSheets();
}
function toggleCheckbox(checkbox) {
  checkbox.classList.toggle("checked");
}

function calculateTotalHours() {
  var totalManHour = 0;
  var totalOverTime = 0;
  $("#appendHere tr:not(#appendBefore)").each(function () {
    var manHour = parseFloat($(this).find("td.mh").text());
    var overTime = parseFloat($(this).find("td.ot").text());

    if (!isNaN(manHour)) {
      totalManHour += manHour;
    }
    if (!isNaN(overTime)) {
      totalOverTime += overTime;
    }
  });
  $("#totalMH").text(totalManHour);
  $("#totalOT").text(totalOverTime);
}

function paginateSheets() {
  $(".extra-page").remove();

  const first = $("#toPrint");
  first.css({ height: "297mm", overflow: "hidden", position: "relative" });

  const blocks = [];
  $("#appendHere tr")
    .not("#appendBefore")
    .each(function () {
      if (this.querySelector("td[rowspan]")) blocks.push([this]);
      else if (blocks.length) blocks[blocks.length - 1].push(this);
    });

  const totalRow = $("#appendBefore").detach();
  const footer = first
    .children(".tokenTable, .signature, .sheet-footer")
    .detach();
  blocks.forEach((block) => block.forEach((tr) => $(tr).detach()));
  let page = first;
  let tbody = $("#appendHere");

  const overflows = (sheet) =>
    sheet[0].scrollHeight > sheet[0].clientHeight + 1;

  const addPage = (after) => {
    const header = first.children(".sheet-head").clone();
    header.find("[id]").removeAttr("id");
    const next = $(`
      <div class="extra-page bg-body viewer" style="width:210mm;height:297mm;overflow:hidden;position:relative;padding:10mm 10mm 10mm 20mm;">
        <div class="table-cont" style="width:100%">
          <table class="w-100">
            <thead style="border:1px solid #000">${first.find("thead").html()}</thead>
            <tbody></tbody>
          </table>
        </div>
      </div>`);
    next.prepend(header);
    after.after(next);
    return next;
  };

  blocks.forEach((block) => {
    block.forEach((tr) => tbody.append(tr));
    if (!overflows(page)) return;
    block.forEach((tr) => $(tr).detach());
    page = addPage(page);
    tbody = page.find("tbody");
    block.forEach((tr) => tbody.append(tr));
  });

  tbody.append(totalRow);
  page.append(footer);

  while (overflows(page)) {
    const rows = tbody.children("tr").not(totalRow).toArray();
    if (!rows.length) break;

    const block = [];
    for (let i = rows.length - 1; i >= 0; i--) {
      block.unshift(rows[i]);
      if (rows[i].querySelector("td[rowspan]")) break;
    }
    if (block.length === rows.length) break;

    block.forEach((tr) => $(tr).detach());
    page = addPage(page);
    tbody = page.find("tbody");
    block.forEach((tr) => tbody.append(tr));
    tbody.append(totalRow);
    page.append(footer);
  }
  showSheet(0);
}

function currentSheetIndex() {
  const sheets = $("#toPrint, .extra-page");
  const index = sheets.index(sheets.filter(":not(.is-hidden)").first());
  return index < 0 ? 0 : index;
}

function showSheet(index) {
  const sheets = $("#toPrint, .extra-page");
  const count = sheets.length;
  const page = Math.max(0, Math.min(index, count - 1));
  sheets.each(function (i) {
    $(this).toggleClass("is-hidden", i !== page);
  });
  $("#sheetPageLabel").text(page + 1 + " / " + count);
  $("#sheetPrev").prop("disabled", page === 0);
  $("#sheetNext").prop("disabled", page === count - 1);
  $("#sheetPager").toggleClass("d-none", count < 2);
}

function setCurrentMonth() {
  var currentDate = new Date();
  var year = currentDate.getFullYear();
  var month = (currentDate.getMonth() + 1).toString().padStart(2, "0");
  $("#idMonth").val(`${year}-${month}`);
}

function setViewer() {
  setViewerDate();
  setViewerLoc();
  setViewerName();
  setViewerGroup();
  setPreparedBy();
  setCheckedBy();
  setApprovedBy();
  setKhiRep();
}
function setViewerDate() {
  var mo = $("#idMonth").val();
  var yr = parseInt(mo.split("-")[0]);
  var moIndex = parseInt(mo.split("-")[1]) - 1;

  var monthName = monthNames[moIndex];

  $("#viewDate").text(`${monthName}, ${yr}`);
}
function setViewerLoc() {
  var loc = $("#idLoc").val();

  $("#viewLoc").text(loc);
}
function setViewerName() {
  var iba = parseInt($("#idEmp option:selected").attr("emp-id"));
  if (iba) {
    var emp = $("#idEmp").val();

    $("#viewName").text(emp);
  }
}
function setViewerGroup() {
  var grp = $("#idGroup").val();
  $("#viewGroup").text(grp);
}
function setPreparedBy() {
  var iba = parseInt($("#idEmp option:selected").attr("emp-id"));
  if (iba) {
    var firstName = findFirstNameById(iba, mmbrs);
    var lastName = findLastNameById(iba, mmbrs);
    $("#preparedBy").text(`${firstName} ${lastName}`);
    $("#viewPrepPos").text(getDesig(iba, mmbrs));
  }
}
function setCheckedBy() {
  var iba = parseInt($("#idChecker option:selected").attr("emp-id"));
  var check = $("#idChecker").val();
  if (check == "Select Member . . .") {
    $("#checkedBy").text("");
    $("#viewCheckPos").text("");
  } else {
    var firstName = findFirstNameById(iba, chkrs);
    var lastName = findLastNameById(iba, chkrs);
    $("#checkedBy").text(`${firstName} ${lastName}`);
    $("#viewCheckPos").text(getDesig(iba, chkrs));
  }
}
function setKhiRep() {
  var name = $("#khiName").val() ? $("#khiName").val() : "(KHI Representative)";
  var desig = $("#khiPos").val() ? $("#khiPos").val() : "(Designation)";

  $("#khiBy").text(name);
  $("#viewKhiPos").text(desig);
}
function setApprovedBy() {
  var iba = parseInt($("#idApprover option:selected").attr("emp-id"));
  var check = $("#idApprover").val();
  if (check == "Select Member . . .") {
    $("#approvedBy").text("");
    $("#viewAppPos").text("");
  } else {
    var firstName = findFirstNameById(iba, chkrs);
    var lastName = findLastNameById(iba, chkrs);
    $("#approvedBy").text(`${firstName} ${lastName}`);
    $("#viewAppPos").text(getDesig(iba, chkrs));
  }
}

function clearViewer() {
  $(
    "#viewName, #preparedBy, #viewPrepPos, #checkedBy, #viewCheckPos, #approvedBy, #viewAppPos, #invDays",
  ).text("");
}

function totalCost() {
  var indays = $("#invDays").text() ? parseInt($("#invDays").text()) : 0;
  var tok = $("#invToken").text() ? parseInt($("#invToken").text()) : 0;
  var unit = $("#invUnit").text() ? parseInt($("#invUnit").text()) : 0;
  var total;

  total = tok * unit * indays;

  $("#invTotal").text(parseInt(total).toLocaleString());
}

function countCheck() {
  var checked = $("#selCol .checked");
  var btnText = $("#descriptionList .text-btn");

  if (checked && checked.length != 0) {
    btnText.text(`${checked.length} Selected`);
  } else {
    btnText.text("Select Description");
  }
}
function keepMergedCells(root) {
  const cells = [...root.querySelectorAll("tbody td[rowspan]")];
  cells.forEach((cell) => {
    const span = parseInt(cell.getAttribute("rowspan"), 10);
    if (!span || span < 2) return;
    const text = cell.textContent;
    const tr = cell.parentElement;
    const index = [...tr.children].indexOf(cell);
    const rows = [tr];
    let row = tr;
    for (let i = 1; i < span; i++) {
      row = row.nextElementSibling;
      if (!row || row.tagName !== "TR") break;
      rows.push(row);
    }
    rows.forEach((current, i) => {
      let target = cell;
      if (i > 0) {
        target = cell.cloneNode(false);
        target.removeAttribute("rowspan");
        current.insertBefore(target, current.children[index] || null);
      } else {
        cell.removeAttribute("rowspan");
      }
      target.textContent = i === 0 ? text : "\u00a0";
      target.style.setProperty("vertical-align", "middle", "important");
      target.style.setProperty(
        "border-bottom",
        i < rows.length - 1 ? "none" : "0.25px solid #000",
        "important",
      );
    });
  });
}
function reportHeadRows() {
  var rows = [];
  $("#toPrint table thead tr").each(function () {
    var row = [];
    $(this)
      .children("th")
      .each(function () {
        row.push({
          label: $(this).text().replace(/\s+/g, " ").trim(),
          rowspan: parseInt(this.getAttribute("rowspan"), 10) || 1,
          colspan: parseInt(this.getAttribute("colspan"), 10) || 1,
        });
      });
    rows.push(row);
  });
  function insertColumn(label, beforeLabel) {
    var head = rows[0];
    if (!head) return;
    var already = rows.some(function (row) {
      return row.some(function (cell) {
        return cell.label === label;
      });
    });
    if (already) return;
    var column = { label: label, rowspan: 2, colspan: 1 };
    var at = head.findIndex(function (cell) {
      return cell.label === beforeLabel;
    });
    if (at === -1) head.push(column);
    else head.splice(at, 0, column);
  }
  if ($("#withTokens").prop("checked")) {
    insertColumn("JOB NUMBER", "DESCRIPTION");
    insertColumn("INV. OP.", "PERSON IN-CHARGE");
  }
  return rows;
}
var excelBorder = {
  top: { style: "thin" },
  left: { style: "thin" },
  bottom: { style: "thin" },
  right: { style: "thin" },
};
var weekendFill = {
  type: "pattern",
  pattern: "solid",
  fgColor: { argb: "FFC4C4C4" },
};
function sheetText(value) {
  return String(value == null ? "" : value)
    .replace(/\s+/g, " ")
    .trim();
}
function writeExcelCell(sheet, row, col, value, options) {
  options = options || {};
  var rowspan = options.rowspan || 1;
  var colspan = options.colspan || 1;
  var cell = sheet.getCell(row, col);
  cell.value = value == null ? "" : value;
  cell.alignment = {
    horizontal: options.align || "center",
    vertical: "middle",
    wrapText: true,
  };
  if (options.font) cell.font = options.font;
  if (options.fill) {
    for (var fr = row; fr < row + rowspan; fr++) {
      for (var fc = col; fc < col + colspan; fc++) {
        sheet.getCell(fr, fc).fill = options.fill;
      }
    }
  }
  if (options.border !== false) {
    for (var r = row; r < row + rowspan; r++) {
      for (var c = col; c < col + colspan; c++) {
        sheet.getCell(r, c).border = excelBorder;
      }
    }
  }
  if (rowspan > 1 || colspan > 1) {
    sheet.mergeCells(row, col, row + rowspan - 1, col + colspan - 1);
  }
}
function writeReportHead(sheet, startRow) {
  var occupied = [];
  var columns = {};
  var headerDepth = 0;
  var columnWidths = {
    DATE: 16,
    TIME: 12,
    IN: 12,
    OUT: 12,
    "MAN HOUR": 12,
    "OVER TIME": 12,
    "JOB NUMBER": 25,
    DESCRIPTION: 72,
    "INV. OP.": 12,
    "PERSON IN-CHARGE": 35,
  };
  reportHeadRows().forEach(function (headRow, rIndex) {
    var col = 1;
    headRow.forEach(function (headCell) {
      var row = startRow + rIndex;
      while (occupied[row] && occupied[row][col]) col += 1;
      var rowspan = headCell.rowspan;
      var colspan = headCell.colspan;
      var label = headCell.label;
      columns[label] = col;
      headerDepth = Math.max(headerDepth, rIndex + rowspan);
      var cell = sheet.getCell(row, col);
      cell.value = label;
      if (columnWidths[label]) {
        for (var widthCol = col; widthCol < col + colspan; widthCol++) {
          sheet.getColumn(widthCol).width = columnWidths[label];
        }
      }
      cell.alignment = {
        horizontal: "center",
        vertical: "middle",
        wrapText: true,
      };
      cell.font = { bold: true, size: 10 };
      for (var rr = row; rr < row + rowspan; rr++) {
        occupied[rr] = occupied[rr] || [];
        for (var cc = col; cc < col + colspan; cc++) {
          occupied[rr][cc] = true;
          sheet.getCell(rr, cc).border = excelBorder;
        }
      }
      if (rowspan > 1 || colspan > 1) {
        sheet.mergeCells(row, col, row + rowspan - 1, col + colspan - 1);
      }
      col += colspan;
    });
  });
  return { columns: columns, nextRow: startRow + headerDepth };
}
function writeInvOp(sheet, row, col, tokenOn, line, fill) {
  var mark = "☐";
  if (tokenOn) {
    var box = line.find(".toke");
    if (!box.length) mark = "";
    else if (box.hasClass("checked")) mark = "☑";
  }
  writeExcelCell(sheet, row, col, mark, {
    font: { name: "Segoe UI Symbol", size: 14 },
    fill: fill,
  });
}
function writeMonthRows(sheet, columns, startRow) {
  var tokenOn = $("#withTokens").prop("checked");
  var lines = $("#toPrint tbody tr, .extra-page tbody tr")
    .not("#appendBefore")
    .toArray();
  var excelRow = startRow;
  var index = 0;
  while (index < lines.length) {
    var first = $(lines[index]);
    var spanned = first.children("td[rowspan]");
    var span = spanned.length
      ? parseInt(spanned.first().attr("rowspan"), 10) || 1
      : 1;
    if (index + span > lines.length) span = lines.length - index;
    var gridSpan = 0;
    for (var look = 0; look < span; look++) {
      var lookLine = $(lines[index + look]);
      var lookDate = look === 0 ? sheetText(spanned.eq(0).text()) : "";
      var lookWork =
        sheetText(lookLine.find("td.mh").text()) !== "" ||
        sheetText(lookLine.find("td.ot").text()) !== "" ||
        sheetText(lookLine.find("td.des").text()) !== "";
      if (lookDate === "" && !lookWork) break;
      gridSpan = look + 1;
    }
    for (var offset = 0; offset < span; offset++) {
      var line = $(lines[index + offset]);
      var row = excelRow + offset;
      var onGrid = offset < gridSpan;
      var cellBorder = onGrid ? undefined : false;
      var fill = onGrid && line.hasClass("weekend") ? weekendFill : undefined;
      if (offset === 0 && spanned.length) {
        writeExcelCell(
          sheet,
          row,
          columns.DATE,
          sheetText(spanned.eq(0).text()),
          {
            rowspan: gridSpan || 1,
            border: cellBorder,
            fill: fill,
          },
        );
        writeExcelCell(
          sheet,
          row,
          columns.IN,
          sheetText(spanned.eq(1).text()),
          {
            rowspan: gridSpan || 1,
            border: cellBorder,
            fill: fill,
          },
        );
        writeExcelCell(
          sheet,
          row,
          columns.OUT,
          sheetText(spanned.eq(2).text()),
          {
            rowspan: gridSpan || 1,
            border: cellBorder,
            fill: fill,
          },
        );
      }
      writeExcelCell(
        sheet,
        row,
        columns["MAN HOUR"],
        sheetText(line.find("td.mh").text()),
        { border: cellBorder, fill: fill },
      );
      writeExcelCell(
        sheet,
        row,
        columns["OVER TIME"],
        sheetText(line.find("td.ot").text()),
        { border: cellBorder, fill: fill },
      );
      if (columns["JOB NUMBER"]) {
        writeExcelCell(
          sheet,
          row,
          columns["JOB NUMBER"],
          sheetText(line.find("td.jn").text()),
          { border: cellBorder, fill: fill },
        );
      }
      writeExcelCell(
        sheet,
        row,
        columns.DESCRIPTION,
        sheetText(line.find("td.des").text()),
        { align: "left", border: cellBorder, fill: fill },
      );
      if (onGrid && columns["INV. OP."]) {
        writeInvOp(sheet, row, columns["INV. OP."], tokenOn, line, fill);
      }
      if (columns["PERSON IN-CHARGE"]) {
        writeExcelCell(
          sheet,
          row,
          columns["PERSON IN-CHARGE"],
          sheetText(line.find("td.pic").text()),
          { border: cellBorder, fill: fill },
        );
      }
    }
    excelRow += span;
    index += span;
  }
  var lastCol = 1;
  Object.keys(columns).forEach(function (key) {
    if (columns[key] > lastCol) lastCol = columns[key];
  });
  var lastDayRow = startRow - 1;
  for (var scan = startRow; scan < excelRow; scan++) {
    var dateCell = sheet.getCell(scan, columns.DATE);
    var dateIsMaster =
      !dateCell.isMerged ||
      (dateCell.master && dateCell.master.address === dateCell.address);
    var dateVal = dateIsMaster ? sheetText(dateCell.value) : "";
    var hourVal = sheetText(sheet.getCell(scan, columns["MAN HOUR"]).value);
    var otVal = sheetText(sheet.getCell(scan, columns["OVER TIME"]).value);
    var descVal = sheetText(sheet.getCell(scan, columns.DESCRIPTION).value);
    if (dateVal || hourVal || otVal || descVal) lastDayRow = scan;
  }
  for (var blank = lastDayRow + 1; blank < excelRow; blank++) {
    for (var col = 1; col <= lastCol; col++) {
      var open = sheet.getCell(blank, col);
      if (
        open.isMerged &&
        open.master &&
        open.master.address !== open.address
      ) {
        continue;
      }
      open.value = null;
      open.border = {};
    }
  }
  writeExcelCell(sheet, excelRow, columns.DATE, "TOTAL HOURS", {
    colspan: columns.OUT - columns.DATE + 1,
    font: { bold: true },
  });
  writeExcelCell(
    sheet,
    excelRow,
    columns["MAN HOUR"],
    sheetText($("#totalMH").text()),
    {
      font: { bold: true },
    },
  );
  writeExcelCell(
    sheet,
    excelRow,
    columns["OVER TIME"],
    sheetText($("#totalOT").text()),
    { font: { bold: true } },
  );
  for (var openCol = columns["OVER TIME"] + 1; openCol <= lastCol; openCol++) {
    var openTotal = sheet.getCell(excelRow, openCol);
    openTotal.value =
      openCol === columns.DESCRIPTION ? sheetText($("#notes").text()) : null;
    openTotal.border = {};
    if (openCol === columns.DESCRIPTION) {
      openTotal.font = { bold: true };
      openTotal.alignment = {
        horizontal: "left",
        vertical: "middle",
        wrapText: true,
      };
    }
  }
  return excelRow + 1;
}
function writeTokenTable(sheet, startRow) {
  var fields = [
    ["Inventor Total Days", 1, $("#invDays").text()],
    ["Token Rate", 1, $("#invToken").text()],
    ["Unit Rate (Yen)", 2, $("#invUnit").text()],
    ["Total Cost (Yen)", 2, $("#invTotal").text()],
  ];
  var col = 1;
  fields.forEach(function (field) {
    writeExcelCell(sheet, startRow, col, field[0], {
      colspan: field[1],
      font: { bold: true },
    });
    writeExcelCell(sheet, startRow + 1, col, sheetText(field[2]), {
      colspan: field[1],
      font: { bold: true },
    });
    col += field[1];
  });
}
function saveToExcel() {
  var book = TableToExcel.initWorkBook();
  var sheet = TableToExcel.initSheet(book, "Monthly Individual Report");
  var info = [
    ["Name", $("#viewName").text()],
    ["KDT Group", $("#viewGroup").text()],
    ["Month, Year", $("#viewDate").text()],
    ["Location", $("#viewLoc").text()],
  ];
  info.forEach(function (row, index) {
    var label = sheet.getCell(index + 1, 1);
    var value = sheet.getCell(index + 1, 2);
    label.value = row[0];
    value.value = row[1];
    value.font = { bold: true };
  });
  var head = writeReportHead(sheet, info.length + 3);
  var afterTable = writeMonthRows(sheet, head.columns, head.nextRow);
  if ($("#withTokens").prop("checked")) {
    writeTokenTable(sheet, afterTable + 1);
  }
  TableToExcel.save(book, "Monthly_Individual_Report.xlsx");
}
function saveToPDF() {
  $(".custom-checkbox:not(.checked)").addClass("d-none");
  const sheets = $("#toPrint, .extra-page").toArray();
  const current = currentSheetIndex();
  const doc = new jsPDF({
    orientation: "portrait",
    unit: "mm",
    format: "a4",
    displayMode: "fullwidth",
    userUnit: 1,
  });

  const capture = (index) => {
    if (index >= sheets.length) {
      doc.save("Monthly_Individual_Report.pdf");
      $(".custom-checkbox:not(.checked)").removeClass("d-none");
      showSheet(current);
      return;
    }
    showSheet(index);
    $(sheets[index]).css("scale", "1");
    html2canvas(sheets[index], {
      scale: 2,
      backgroundColor: "#ffffff",
      onclone(doc) {
        keepMergedCells(doc);
      },
    }).then((canvas) => {
      if (index > 0) doc.addPage();
      doc.addImage(
        canvas.toDataURL("image/jpeg", 0.95),
        "JPEG",
        0,
        0,
        210,
        297,
      );
      $(sheets[index]).css("scale", "");
      capture(index + 1);
    });
  };
  capture(0);
}
function checkLogin() {
  return new Promise((resolve, reject) => {
    $.ajax({
      url: "php/check_login.php",
      success: function (data) {
        const emp_deets = $.parseJSON(data);
        if (Object.keys(emp_deets).length < 1) {
          reject("Not logged in"); // Reject the promise
        } else {
          resolve(emp_deets); // Resolve the promise with empDetails
        }
      },
    });
  });
}
function checkLoc() {
  var local = [0, 1, 2, -1];
  var loc = parseInt($("#idLoc").find(":selected").attr("loc-id"));
  if (local.includes(loc)) {
    $(".checker, .approver").removeClass("d-none");
    $(".signature")
      .addClass("justify-content-between")
      .removeClass("justify-content-around");
  } else {
    $(".checker, .approver").addClass("d-none");
    $(".signature")
      .removeClass("justify-content-between")
      .addClass("justify-content-around");
  }
}
function getGroups() {
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_groups.php",
      data: {
        empnum: empDetails["empNum"],
      },
      dataType: "json",
      success: function (data) {
        const groups = data;
        if (Object.keys(groups).length < 1) {
          reject("No groups found"); // Reject the promise
        } else {
          resolve(groups); // Resolve the promise with empDetails
        }
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.1");
        }
      },
    });
  });
}
function createGroupSelection(groups) {
  const grpSel = $("#idGroup");
  grpSel.empty();
  groups.forEach((group) => {
    const option = $("<option>").attr("group-id", group.id).text(group.name);
    grpSel.append(option);
  });
}
function getMembers() {
  const groupSel = $("#idGroup").val();
  const ymSel = $("#idMonth").val();
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_members.php",
      data: {
        empGroup: groupSel,
        ymSelect: ymSel,
        empnum: empDetails["empNum"],
      },
      dataType: "json",
      success: function (data) {
        const members = data;
        resolve(members);
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.2");
        }
      },
    });
  });
}
function createMembers(members) {
  const memSel = $("#idEmp");
  const selectedMember = parseInt(memSel.find(":selected").attr("emp-id"));
  memSel.html(`<option val="" hidden>Select Member . . .</option>`);

  members.forEach((member) => {
    const option = $("<option>")
      .attr("emp-id", member.id)
      .text(`${member.fname} ${member.sname}`);
    memSel.append(option);
  });
  if (selectedMember) {
    var selectedOption = memSel.find(`option[emp-id=${selectedMember}]`);
    selectedOption.prop("selected", true);
    $("#idEmp").change();
  }
}
function getLocations() {
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "GET",
      url: "php/get_locations.php",
      dataType: "json",
      success: function (data) {
        const locations = data;
        if (Object.keys(locations).length < 1) {
          reject("No locations found"); // Reject the promise
        } else {
          resolve(locations); // Resolve the promise with empDetails
        }
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.3");
        }
      },
    });
  });
}
function createLocationSelection(locations) {
  const locSel = $("#idLoc");
  locSel.empty();
  locations.forEach((location) => {
    const option = $("<option>")
      .attr("loc-id", location.id)
      .text(location.name);
    locSel.append(option);
  });
}
function getCheckers() {
  const groupSel = $("#idGroup").val();
  const ymSel = $("#idMonth").val();
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_checkers.php",
      data: {
        empGroup: groupSel,
        ymSelect: ymSel,
      },
      dataType: "json",
      success: function (data) {
        const checkers = data;
        resolve(checkers);
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.4");
        }
      },
    });
  });
}
function createCheckers(checkers) {
  const chkSel = $("#idChecker");
  const appSel = $("#idApprover");
  const selectedChecker = parseInt(chkSel.find(":selected").attr("emp-id"));
  const selectedApprover = parseInt(appSel.find(":selected").attr("emp-id"));
  chkSel.html("<option>Select Member . . .</option>");
  appSel.html("<option>Select Member . . .</option>");
  checkers.forEach((checker) => {
    const option = $("<option>")
      .attr("emp-id", checker.id)
      .text(`${checker.fname} ${checker.sname}`);
    chkSel.append(option);
    appSel.append(option.clone());
  });

  if (selectedChecker) {
    var chkOption = chkSel.find(`option[emp-id=${selectedChecker}]`);
    chkOption.prop("selected", true);
  }
  if (selectedApprover) {
    var appOption = appSel.find(`option[emp-id=${selectedApprover}]`);
    appOption.prop("selected", true);
  }
}
function getDesig(empid, memlist) {
  return memlist.find((item) => item.id == empid).desig;
}
function findFirstNameById(empid, memlist) {
  const result = memlist.find((item) => item.id === empid);
  return result ? abbreviateFirstName(result.fname) : null;
}
function findLastNameById(empid, memlist) {
  const result = memlist.find((item) => item.id === empid);
  return result ? result.sname : null;
}
function abbreviateFirstName(firstName) {
  const initials =
    firstName
      .split(" ")
      .map((part) => part.charAt(0))
      .join(".") + ".";
  return initials;
}
function getCoretime() {
  const ymSel = $("#idMonth").val();
  const selLoc = parseInt($("#idLoc").find(":selected").attr("loc-id"));
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_coretime.php",
      data: {
        selLoc: JSON.stringify(selLoc),
        ymSel: ymSel,
      },
      dataType: "json",
      success: function (data) {
        const coretime = data;
        if (Object.keys(coretime).length < 1) {
          reject("No coretime found"); // Reject the promise
        } else {
          resolve(coretime); // Resolve the promise with empDetails
        }
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.5");
        }
      },
    });
  });
}
function fillCoretime(cores) {
  const timeMappings = {
    Time: ["#sTime", "#eTime"],
    Lunch: ["#sLunch", "#eLunch"],
    Dinner: ["#sDinner", "#eDinner"],
  };
  Object.keys(timeMappings).forEach((event) => {
    const [startId, endId] = timeMappings[event];
    $(startId).val(cores[event]["start"]);
    $(endId).val(cores[event]["end"]);
  });

  $(".cts").each(function () {
    $(this).data("prevValue", $(this).val());
  });
}
function changeCoretime() {
  const sTime = $("#sTime").val();
  const eTime = $("#eTime").val();
  const sLunch = $("#sLunch").val();
  const eLunch = $("#eLunch").val();
  const sDinner = $("#sDinner").val();
  const eDinner = $("#eDinner").val();
  crtime = {
    Time: {
      start: sTime,
      end: eTime,
    },
    Lunch: {
      start: sLunch,
      end: eLunch,
    },
    Dinner: {
      start: sDinner,
      end: eDinner,
    },
  };
}
function clockMinutes(value) {
  if (!value) return null;
  var parts = String(value).split(":");
  if (parts.length < 2) return null;
  return parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
}
function formatClock(minutes) {
  var day = ((minutes % (24 * 60)) + 24 * 60) % (24 * 60);
  var h = Math.floor(day / 60);
  var m = day % 60;
  return (h < 10 ? "0" : "") + h + ":" + (m < 10 ? "0" : "") + m;
}
function applyDayClock(entries) {
  if (!entries || !entries[0] || !crtime || !crtime.Time || !crtime.Time.start)
    return;
  var manHours = 0;
  entries.forEach(function (entry) {
    var hours = entry && parseFloat(entry.hours);
    if (!isNaN(hours)) manHours += hours;
  });
  if (manHours <= 0) {
    entries.forEach(function (entry) {
      if (!entry) return;
      entry.start = " ";
      entry.end = " ";
    });
    return;
  }
  var startMin = clockMinutes(crtime.Time.start);
  if (startMin == null) return;
  var half = "";
  entries.forEach(function (entry) {
    if (!entry || !entry.half) return;
    if (entry.half === "am") half = "am";
    else if (entry.half === "pm" && half !== "am") half = "pm";
  });
  var lunchStart = clockMinutes(crtime.Lunch && crtime.Lunch.start);
  var lunchEnd = clockMinutes(crtime.Lunch && crtime.Lunch.end);
  var dinnerStart = clockMinutes(crtime.Dinner && crtime.Dinner.start);
  var dinnerEnd = clockMinutes(crtime.Dinner && crtime.Dinner.end);
  if (half === "am" && lunchEnd != null) {
    startMin = lunchEnd;
  }
  var endMin = startMin + manHours * 60;
  if (
    lunchStart != null &&
    lunchEnd != null &&
    lunchStart >= startMin &&
    lunchEnd <= endMin
  ) {
    endMin += lunchEnd - lunchStart;
  }
  if (
    dinnerStart != null &&
    dinnerEnd != null &&
    dinnerStart >= startMin &&
    dinnerEnd <= endMin
  ) {
    endMin += dinnerEnd - dinnerStart;
  }
  var startText = formatClock(startMin);
  var endText = formatClock(endMin);
  entries.forEach(function (entry) {
    if (!entry) return;
    entry.start = startText;
    entry.end = endText;
  });
}
function formatBuic(codes) {
  const list = Array.isArray(codes) ? codes.filter((code) => code) : [];
  if (list.length < 2) return list[0] || "";
  const last = list.pop();
  return list.join(" ") + " & " + last;
}
let latestRepdata = null;
let latestBuic = [];
let buicTouched = false;
function selectedBuics() {
  return $("#buicFilter .item.checked")
    .map(function () {
      return $(this).attr("data-buic");
    })
    .get();
}
function filterByBuic(repdata, filters) {
  if (!repdata || !filters.length || filters.indexOf("all") !== -1)
    return repdata;
  const filtered = {};
  Object.keys(repdata).forEach((day) => {
    const entries = (repdata[day] || []).filter((entry) => {
      if (!entry) return false;
      if (filters.indexOf("kdt") !== -1 && entry.indirect) return true;
      return filters.indexOf(entry.buic) !== -1;
    });
    if (entries.length) filtered[day] = entries;
  });
  return filtered;
}
function updateBuicButton() {
  const selected = selectedBuics();
  const labels = { all: "ALL", kdt: "KDT" };
  if (!buicTouched || !selected.length) {
    $("#buicList .buic-btn").text("Select BU in Charge");
    return;
  }
  if (selected.indexOf("all") !== -1) {
    $("#buicList .buic-btn").text("ALL");
    return;
  }
  $("#buicList .buic-btn").text(
    selected.map((code) => labels[code] || code).join(", "),
  );
}
function renderBuicOptions(codes) {
  const available = ["all", "kdt"].concat(codes || []);
  const current = selectedBuics().filter(
    (code) => available.indexOf(code) !== -1,
  );
  const labels = { all: "ALL", kdt: "KDT" };
  $("#buicFilter").html(
    available
      .map((code) => {
        const label = labels[code] || code;
        const checked = current.indexOf(code) !== -1 ? " checked" : "";
        return `<li class="item rounded-1 gap-2${checked}" data-buic="${code}">
          <span class="checkboxx"><i class="bx bx-check text-white"></i></span>
          <span class="item-text">${label}</span>
        </li>`;
      })
      .join(""),
  );
  updateBuicButton();
}
function setBuicNote(filters, allCodes) {
  const specific = (filters || []).filter((code) => code && code !== "all");
  let buicText = "";
  if (specific.length) {
    buicText = formatBuic(
      specific.map((code) => (code === "kdt" ? "KDT" : code)),
    );
  } else if (
    $("#excludeKDT").is(":checked") ||
    $("#includeOGP").is(":checked")
  ) {
    buicText = formatBuic(allCodes);
  }
  $("#notes").text(buicText ? "BU in Charge : " + buicText : "");
}
function showBuicReport() {
  const filters = selectedBuics();
  setBuicNote(filters, latestBuic);
  createTable(filterByBuic(latestRepdata, filters));
  addToke();
}
function getReportData() {
  const empSelect = parseInt($("#idEmp option:selected").attr("emp-id"));
  const groupSel = $("#idGroup").val();
  const selColumns = $("#selCol .checked")
    .filter((_, element) => element.id !== "hrschk")
    .map((_, element) => element.id)
    .get();
  const hrsChk = $("#hrschk").hasClass("checked");
  const ymSel = $("#idMonth").val();
  const exclude = $("#excludeKDT").is(":checked");
  const ogp = $("#includeOGP").is(":checked");
  const core = crtime;
  const locSelect = parseInt($("#idLoc").find(":selected").attr("loc-id"));
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_report_data.php",
      data: {
        empSelect: empSelect,
        groupSel: groupSel,
        ymSelect: ymSel,
        locSelect: locSelect,
        selColumns: JSON.stringify(selColumns),
        exclude: JSON.stringify(exclude),
        ogp: JSON.stringify(ogp),
        hrsChk: JSON.stringify(hrsChk),
        core: JSON.stringify(core),
      },
      dataType: "json",
      success: function (data) {
        latestRepdata = data.data || {};
        latestBuic = Array.isArray(data.buic) ? data.buic : [];
        renderBuicOptions(latestBuic);
        const filters = selectedBuics();
        setBuicNote(filters, latestBuic);
        resolve(filterByBuic(latestRepdata, filters));
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred hehe.6");
        }
      },
    });
  });
}
function getHolidays() {
  const ymSel = $("#idMonth").val();
  const selLoc = parseInt($("#idLoc").find(":selected").attr("loc-id"));
  return new Promise((resolve, reject) => {
    $.ajax({
      type: "POST",
      url: "php/get_holidays.php",
      data: {
        selLoc: JSON.stringify(selLoc),
        ymSel: ymSel,
      },
      dataType: "json",
      success: function (data) {
        const holidays = data;
        resolve(holidays);
      },
      error: function (xhr, status, error) {
        if (xhr.status === 404) {
          reject("Not Found Error: The requested resource was not found.");
        } else if (xhr.status === 500) {
          reject("Internal Server Error: There was a server error.");
        } else {
          reject("An unspecified error occurred.7");
        }
      },
    });
  });
}
function addToke() {
  $.each(tokens, function (_, token) {
    if (!token || !token.date) return;
    var seen = 0;
    $("tr").each(function () {
      if (dateOfRow(this) !== token.date) return;
      if (!$(this).find(".toke").length) return;
      if (seen === token.nth) {
        $(this).find(".custom-checkbox").addClass("checked");
        return false;
      }
      seen++;
    });
  });
}
function isAllTokeChecked() {
  var toks = $(".toke").length;
  var chekTok = $(".toke.checked").length;
  $("#checkAllTokens").prop("checked", false);
  if (toks && toks === chekTok) {
    $("#checkAllTokens").prop("checked", true);
  }
}
function valiDate(start, end) {
  return start <= end;
}

//#endregion
