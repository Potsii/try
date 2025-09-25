<div class="modal fade" id="updateModalMovie" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Update Movie</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="updateMovieForm" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="movieID" name="id">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateMovieName" class="form-label">Movie Title</label>
                                <input type="text" class="form-control" id="updateMovieName" name="movieName" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateReleaseDate" class="form-label">Release Date</label>
                                <input type="date" class="form-control" id="updateReleaseDate" name="releaseDate" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateCinemaName" class="form-label">Cinema</label>
                                <select class="form-select" id="updateCinemaName" name="cinemaID" required>
                                    <option value="">Select Cinema</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateDuration" class="form-label">Duration (minutes)</label>
                                <input type="number" class="form-control" id="updateDuration" name="duration" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateRating" class="form-label">Rating</label>
                                <select class="form-select" id="updateRating" name="rating" required>
                                    <option value="">Select Rating</option>
                                    <option value="G">G</option>
                                    <option value="PG">PG</option>
                                    <option value="PG-13">PG-13</option>
                                    <option value="R">R</option>
                                    <option value="NC-17">NC-17</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="updateMovieImage" class="form-label">Movie Poster</label>
                                <input type="file" class="form-control" id="updateMovieImage" name="pictureFile" accept="image/*">
                                <input type="hidden" id="oldMoviePicture" name="oldPicture">
                                <input type="hidden" id="pictureName" name="picture">
                                <small class="text-muted">Leave empty to keep current image. Max size: 5MB</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="updateDescription" class="form-label">Description</label>
                        <textarea class="form-control" id="updateDescription" name="description" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update Movie</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../includes/updateMovie.inc.js"></script>
