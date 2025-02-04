<!-- Status Modal -->
<div class="modal fade" id="statusmodal" tabindex="-1" role="dialog" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="statusUpdateForm">
                @csrf
                @method('PUT')
                <input type="hidden" id="matchId" value="{{ $match->id }}">
                <div class="modal-header">
                    <h5 class="modal-title" id="statusModalLabel">Take Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="remark" class="form-label">Remark:</label>
                        <textarea name="Remark" id="Remark" class="form-control" rows="3" required>{{ $match->Remark ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status:</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="Pending" {{ old('status', $match->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                            <option value="Approved" {{ old('status', $match->status) == 'Approved' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ old('status', $match->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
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
            <form method="POST" action="{{ route('matchreport.update', $match->id) }}">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="reportModalLabel">Update Match Report</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="docmsg" class="form-label">Match Report:</label>
                        <textarea name="docmsg" id="docmsg" class="form-control" rows="5" required>{{ $match->DocMsg ?? '' }}</textarea>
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
                    <form id="updateMatchForm">
                        @csrf
                        <input type="hidden" name="id" value="{{ $match->id }}">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="updateModalLabel">Update Match</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Match Name</label>
                                    <input type="text" class="form-control" name="name" value="{{ $match->name }}">
                                </div>
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" class="form-control" name="date" value="{{ $match->date }}">
                                </div>
                                <div class="mb-3">
                                    <label for="time" class="form-label">Time</label>
                                    <select class="form-control" name="time_id">
                                        @foreach ($times as $time)
                                            <option value="{{ $time->id }}" {{ old('time_id', $match->time_id) == $time->id ? 'selected' : '' }}>
                                                {{ \Carbon\Carbon::parse($time->time)->format('h:i A') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="mb-3">
                                    <label for="description" class="form-label">Match Desc</label>
                                    <input type="text" class="form-control" name="description" value="{{ $match->description }}">
                                </div>

                                <div class="mb-3">
                                    <label for="venue" class="form-label">Venue</label>
                                    <input type="text" class="form-control" name="venue" value="{{ $match->venue }}">
                                </div>
                                <div class="mb-3">
                                    <label for="remark" class="form-label">Remarks</label>
                                    <textarea class="form-control" name="Remark">{{ $match->Remark }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control" name="status">
                                    <option value="Pending" {{ old('status', $match->status) == 'Pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="Approved" {{ old('status', $match->status) == 'Approved' ? 'selected' : '' }}>Completed</option>
                                     <option value="Cancelled" {{ old('status', $match->status) == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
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

    
<!-- Update Result Modal -->
<!-- Update Result Modal -->
<div class="modal fade" id="updateResultModal" tabindex="-1" aria-labelledby="updateResultModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateResultModalLabel">Update Match Result</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="updateResultForm">
                    <!-- Team A (Group) -->
                    <div class="mb-3">
                        <label for="teamA" class="form-label">Team A (Your Group)</label>
                        <input type="text" class="form-control" id="teamA" value="{{ $match->group->name }}" disabled>
                        <input type="hidden" id="groupId" value="{{ $match->group_id }}">
                    </div>
                    <div class="mb-3">
                        <label for="teamAScore" class="form-label">Team A Score</label>
                        <input type="number" class="form-control" id="teamAScore" placeholder="Enter Team A Score" min="0" required>
                    </div>
                    <!-- Team B -->
                    <div class="mb-3">
                        <label for="teamB" class="form-label">Team B Name</label>
                        <input type="text" class="form-control" id="teamB" placeholder="Enter Team B Name" required>
                    </div>
                    <div class="mb-3">
                        <label for="teamBScore" class="form-label">Team B Score</label>
                        <input type="number" class="form-control" id="teamBScore" placeholder="Enter Team B Score" min="0" required>
                    </div>
                    <!-- Save Button -->
                    <button type="button" class="btn btn-primary" id="saveResultButton">Save Result</button>
                </form>
            </div>
        </div>
    </div>
</div>
