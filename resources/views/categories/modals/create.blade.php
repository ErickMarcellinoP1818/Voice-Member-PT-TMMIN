<!-- Create Category Modal -->
<div class="modal fade" id="createCategoryModal" tabindex="-1" aria-labelledby="createCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="createCategoryModalLabel">
                    <i class="fas fa-plus me-1"></i> Create New Category
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createCategoryForm">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="create_name" class="form-label">Category Name</label>
                        <input type="text" name="name" id="create_name" class="form-control" required>
                        <div class="invalid-feedback" id="create_name_feedback"></div>
                    </div>

                    <div class="alert alert-success d-none" id="create-success-message">
                        Category created successfully!
                    </div>
                    <div class="alert alert-danger d-none" id="create-error-message">
                        An error occurred while creating the category.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="create-category-btn">
                        <i class="fas fa-save me-1"></i> Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
