// Small JavaScript check before submitting a task.
document.getElementById("taskForm").addEventListener("submit", function(event) {
    var task = document.getElementById("taskInput").value.trim();

    if (task === "") {
        event.preventDefault();
        alert("Please enter a task first.");
    }
});