let tribute;
$(function () {
  "use strict";
  $(document.body).on("change", "#category", function (event) {
    var selectedValue = $(this).val();
    var fields = _.filter(merge_fields, function (num) {
      return (
        typeof num[selectedValue] != "undefined" ||
        typeof num["other"] != "undefined" ||
        typeof num["staff"] != "undefined" ||
        typeof num["client"] != "undefined"
      );
    });

    var other_index = _.findIndex(fields, function (data) {
      return _.allKeys(data)[0] == "other";
    });
    var staff_index = _.findIndex(fields, function (data) {
      return _.allKeys(data)[0] == "staff";
    });
    var client_index = _.findIndex(fields, function (data) {
      return _.allKeys(data)[0] == "client";
    });
    var selected_index = _.findIndex(fields, function (data) {
      return _.allKeys(data)[0] == selectedValue;
    });

    var options = [];

    if (fields[selected_index]) {
      fields[selected_index][selectedValue].forEach((field) => {
        if (field.name != "") {
          options.push({ key: field.name, value: field.key });
        }
      });
    }
    if (fields[other_index]) {
      fields[other_index]["other"].forEach((field) => {
        if (field.name != "") {
          options.push({ key: field.name, value: field.key });
        }
      });
    }
    if (fields[staff_index]) {
      fields[staff_index]["staff"].forEach((field) => {
        if (field.name != "") {
          options.push({ key: field.name, value: field.key });
        }
      });
    }
    if (fields[client_index]) {
      fields[client_index]["client"].forEach((field) => {
        if (field.name != "") {
          options.push({ key: field.name, value: field.key });
        }
      });
    }

    tribute = new Tribute({
      values: options,
      selectClass: "highlights",
    });
    tribute.detach(document.querySelectorAll(".mentionable"));
    tribute.attach(document.querySelectorAll(".mentionable"));
  });
  $("#category").trigger("change");

  appValidateForm($("#template_mapping_form"), {
    category: "required",
    template_name: "required",
    send_to: "required",
  });
});

function refreshTribute() {
  "use strict";
  if ($("#category").val() != "") {
    tribute.attach(document.querySelectorAll(".mentionable"));
  }
}
