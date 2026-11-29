$(function () {
  let sortBy = "name";
  let sortDir = "asc";
  let timer = null;

  // Escape text before putting it into HTML
  function esc(text) {
    return $("<div>").text(text).html();
  }

  // Wrap the matching part of a name in <mark>
  function highlight(text, term) {
    const safe = esc(text);
    if (!term) return safe;
    const pattern = term.replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    const re = new RegExp("(" + esc(pattern) + ")", "gi");
    return safe.replace(re, "<mark>$1</mark>");
  }

  function loadStudents() {
    const term = $.trim($("#search").val());

    $("#status").html('<span class="spinner"></span>Searching...');

    $.ajax({
      url: "search.php",
      method: "GET",
      dataType: "json",
      data: {
        search: term,
        department: $("#department").val(),
        sort: sortBy,
        dir: sortDir
      }
    })
    .done(function (students) {
      const $body = $("#results").empty();

      if (students.length === 0) {
        $body.append('<tr><td colspan="3" class="empty">No students found.</td></tr>');
        $("#status").text("0 results");
        return;
      }

      $.each(students, function (i, s) {
        $body.append(
          "<tr>" +
            "<td>" + highlight(s.name, term) + "</td>" +
            "<td>" + esc(s.department) + "</td>" +
            "<td>" + esc(s.email) + "</td>" +
          "</tr>"
        );
      });

      $("#status").text(students.length + (students.length === 1 ? " student found" : " students found"));
    })
    .fail(function (xhr) {
      if (xhr.status === 401) { window.location.href = "login.php"; return; }
      $("#status").text("Could not load students. Check that PHP is running.");
    });
  }

  // Wait 250ms after the last keystroke before sending the request
  $("#search").on("keyup", function () {
    clearTimeout(timer);
    timer = setTimeout(loadStudents, 250);
  });

  // Submit button (or Enter key) searches immediately
  $("#searchForm").on("submit", function (e) {
    e.preventDefault();
    clearTimeout(timer);
    loadStudents();
  });

  $("#department").on("change", loadStudents);

  // Click a column header to sort; click again to reverse
  $("th[data-sort]").on("click", function () {
    const col = $(this).data("sort");
    sortDir = (sortBy === col && sortDir === "asc") ? "desc" : "asc";
    sortBy = col;
    loadStudents();
  });

  loadStudents();
});