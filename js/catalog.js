// Show the modal and store the book ID in a hidden form field
function openModal(bookId) {
    document.getElementById('deleteBookId').value = bookId;
    document.getElementById('confirmModal').style.display = 'flex';
}

// Close the modal without deleting
function closeModal() {
    document.getElementById('confirmModal').style.display = 'none';
}

// Submit the hidden form to actually delete the book
function confirmDelete() {
    document.getElementById('deleteForm').submit();
}
