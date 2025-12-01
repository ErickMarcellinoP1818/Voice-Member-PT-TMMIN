<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning">
                <h5 class="modal-title" id="editCategoryModalLabel">
                    <i class="fas fa-edit me-1"></i> Edit Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCategoryForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="edit_id" name="id">

                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="edit_name" class="form-label">Category Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                        <div class="invalid-feedback" id="edit_name_feedback"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label d-block">Status</label>
                        <div class="btn-group" role="group" aria-label="Category Status">
                            <input type="radio" class="btn-check" name="status" id="edit_status_active" value="aktif">
                            <label class="btn btn-outline-success" for="edit_status_active">Active</label>

                            <input type="radio" class="btn-check" name="status" id="edit_status_inactive" value="non-aktif">
                            <label class="btn btn-outline-danger" for="edit_status_inactive">Inactive</label>
                        </div>
                    </div>

                    <div class="alert alert-success d-none mt-3" id="edit-success-message">
                        Category updated successfully!
                    </div>
                    <div class="alert alert-danger d-none mt-3" id="edit-error-message">
                        An error occurred while updating the category.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="update-category-btn">
                        <i class="fas fa-save me-1"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
