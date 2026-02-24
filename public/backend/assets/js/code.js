$(document).on("click", ".delete-btn", function (e) {
    e.preventDefault();

    let button = $(this);
    let form = button.closest("form");
    let brandId = button.data("id");

    Swal.fire({
        title: "Are you sure ?",
        text: "Delete Item ?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!",
    }).then((result) => {
        if (result.isConfirmed) {
            form.submit();
        }
    });
});
