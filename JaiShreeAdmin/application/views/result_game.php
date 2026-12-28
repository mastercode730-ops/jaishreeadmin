<div class="card">
    <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap mb-3" style="gap: 10px;">
            <div>
                <h4 class="mb-0" style="font-weight:700;color:#0f172a;">End Games &amp; Declared Results</h4>
                <small class="text-muted">View declared results or publish a missed previous-day result against any date.</small>
            </div>
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#MissedResultModal">
                <i class="mdi mdi-calendar-plus mr-1"></i> Add Missed Result
            </button>
        </div>

        <?php if ($this->session->flashdata('bk_flash')): ?>
            <div class="alert alert-success alert-dismissible fade show py-2 px-3" role="alert">
                <?= htmlspecialchars($this->session->flashdata('bk_flash')) ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            </div>
        <?php endif; ?>

        <div class="scroll">
            <table class="table table-striped table-bordered zero-configuration">
                <thead class="table_head">
                    <tr>
                        <th>S.No.</th>
                        <th>Game Name</th>
                        <th>Start Date</th>
                        <th>Start Time</th>
                        <th>End Date</th>
                        <th>End Time</th>
                        <th>Result Date</th>
                        <th>Result Time</th>
                        <th>Result Number</th>
                        <th>Total Bid</th>
                        <th>Cancel Bid</th>
                        <th>Distribute</th>
                        <th>Total P/L</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1;
                    foreach ($data->result() as $row) :
                        $pl = ($row->total_bid_amount - $row->cancel_bet) - $row->total_distribute_amount;
                    ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td style="font-weight:600;white-space:nowrap;"><?= $row->game_name; ?></td>
                            <td style="white-space:nowrap;"><?= $row->start_date; ?></td>
                            <td style="white-space:nowrap;"><?= !empty($row->start_time) ? date("h:i a", strtotime($row->start_time)) : '-' ?></td>
                            <td style="white-space:nowrap;"><?= $row->end_date; ?></td>
                            <td style="white-space:nowrap;"><?= !empty($row->end_time) ? date("h:i a", strtotime($row->end_time)) : '-' ?></td>
                            <td style="white-space:nowrap;font-weight:600;"><?= $row->result_date; ?></td>
                            <td style="white-space:nowrap;"><?= !empty($row->result_time) ? date("h:i a", strtotime($row->result_time)) : '-' ?></td>
                            <td style="font-weight:700;"><?= $row->number ?></td>
                            <td><?= $row->total_bid_amount ?></td>
                            <td><?= $row->cancel_bet ?></td>
                            <td><?= $row->total_distribute_amount ?></td>
                            <td style="font-weight:700;color:<?= $pl >= 0 ? '#059669' : '#dc2626'; ?>;"><?= $pl ?></td>
                            <td>
                                <?php if ($row->status == 1) { ?>
                                    <span class="badge badge-danger">Ended</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="<?= base_url('admin/game_details') ?>?game_id=<?= $row->game_id ?>" title="Game Details">
                                    <i id="<?= $row->game_id ?>" class="fa fa-gamepad" style="background-color: #f8a232;" data-toggl="tooltip" data-placement="top" title="Game Details"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Missed Previous-Day Result Modal -->
<div class="modal fade" id="MissedResultModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background:#0f172a;color:#fff;border-radius:14px 14px 0 0;">
                <h5 class="modal-title" style="font-weight:700;">Publish Missed Previous-Day Result</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" action="<?= base_url('admin/add_missed_result') ?>">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="lab">Select Game <span class="star">*</span></label>
                        <select name="game_id" class="form-control" required>
                            <option value="">-- Choose Game --</option>
                            <?php
                            $all_games = $this->db->order_by('id', 'ASC')->get('game')->result();
                            foreach ($all_games as $g):
                            ?>
                                <option value="<?= $g->id ?>"><?= htmlspecialchars($g->game_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="lab">Result Date (Select Missed Date) <span class="star">*</span></label>
                        <input type="date" name="result_date" value="<?= date('Y-m-d', strtotime('-1 day')) ?>" max="<?= date('Y-m-d') ?>" class="form-control" required>
                        <small class="form-text text-muted">Result will be published against this exact selected date (does not affect today's running game).</small>
                    </div>
                    <div class="form-group">
                        <label class="lab">Result Number (00 - 99) <span class="star">*</span></label>
                        <input type="number" name="number" min="0" max="99" placeholder="Enter 2-digit number (e.g. 45)" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Publish Missed Result</button>
                </div>
            </form>
        </div>
    </div>
</div>
