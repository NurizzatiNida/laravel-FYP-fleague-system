<!-- Status Modal -->
<div class="modal fade" id="statusmodal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <!-- Dynamic Form for AJAX Update -->
            <form id="statusUpdateForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="trainingId" value="{{ $training->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Take Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="Remark" class="form-label">Remark:</label>
                        <textarea name="Remark" id="Remark" class="form-control" rows="3" required>{{ $training->Remark }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="Pending" {{ old('status', $training->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ old('status', $training->status) == 'Approved' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ old('status', $training->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- Report Modal -->
<div class="modal fade" id="reportmodal" tabindex="-1" role="dialog" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('trainingreport.update', $training->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalLabel">Update Training Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="docmsg" class="form-label">Training Report:</label>
                        <textarea name="docmsg" id="docmsg" class="form-control" rows="5" required>{{ $training->DocMsg }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Dynamic Update Modal -->
<!-- Modal -->
<div class="modal fade" id="updateModal" tabindex="-1" aria-labelledby="updateModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="updateTrainingForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $training->id }}">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="updateModalLabel">Update Training</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Training Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $training->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value="{{ $training->date }}">
                                </div>
                                <div class="mb-3">
                                    <label for="time" class="form-label">Time</label>
                                    <select class="form-control" name="time_id">
                                        @foreach ($times as $time)
                                            <option value="{{ $time->id }}" {{ old('time_id', $training->time_id) == $time->id ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::parse($time->time)->format('h:i A') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="venue" class="form-label">Venue</label>
                                    <input type="text" class="form-control" name="venue" value="{{ $training->venue }}">
                                </div>
                                <div class="mb-3">
                                    <label for="Remark" class="form-label">Remarks</label>
                                    <textarea class="form-control" name="Remark">{{ $training->Remark }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" name="status">
                                    <option value="Pending" {{ old('status', $training->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Approved" {{ old('status', $training->status) == 'Approved' ? 'selected' : '' }}>Completed</option>
                                    <option value="Cancelled" {{ old('status', $training->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </div>

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> 
 