
<a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning btn-sm">
    <i class="bi bi-pencil-square"></i> Edit
</a>
<button class="btn btn-danger btn-sm btn-delete deleteButton"
    data-name="{{ $student->nama }}" data-id="{{ $student->id }}">
    <i class="bi bi-trash"></i> Delete
</button>

  <script>
        document.querySelectorAll('.deleteButton').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const studentName = this.getAttribute('data-name');
                const studentId = this.getAttribute('data-id');

                Swal.fire({
                    title: `Are you sure?`,
                    text: `You are about to delete ${studentName}. This action cannot be undone!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send delete request to server
                        fetch(`https://lynx-strong-absolutely.ngrok-free.app/students/${studentId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                            },
                        }).then(response => {
                            if (response.ok) {
                                Swal.fire(
                                    'Deleted!',
                                    `${studentName} has been deleted.`,
                                    'success'
                                ).then(() => location.reload());
                            } else {
                                Swal.fire(
                                    'Error!',
                                    `Failed to delete ${studentName}. Please try again.`,
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });
    </script>
