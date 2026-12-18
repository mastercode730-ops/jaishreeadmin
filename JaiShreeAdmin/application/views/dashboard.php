<div id="main-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <?php if(isset($_GET['submit'])){ ?>
                <?php if($level == 1 || $level == 0){ ?>
                
                <h4 class="mb-4">Last 10days work of Game</h4>
                <div class="scroll">
                    <table class="table table-striped table-bordered">
                        <thead class="table_head">
                            <tr>
                                <th>S no.</th>
                                <th>Date</th>
                                <th>Bet Amount</th>
                                <th>Send Amount</th>
                                <th>P/L</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            foreach ($data10Days->result() as $row) :
                                // $getDistribute = $this->Crud_model->fetch('game', array('id' => $row->game_id));
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td><?= $row->date; ?></td>
                                    <td><?= $row->total_bid_amount; ?></td>
                                    <td><?= $row->total_distribute_amount; ?></td>
                                    <td style="color:<?php echo $row->total_bid_amount-$row->total_distribute_amount>0?'green':'red'; ?>"><?= $row->total_bid_amount-$row->total_distribute_amount ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php }
                }else{ ?>
                    <a class="btn btn-primary" href="?submit" onclick="showLoader()">Check Date Wise Profit Loss</a>

<!-- Loader -->
<div id="loader" style="display: none;">
    <img src="https://cdn.pixabay.com/animation/2023/05/02/04/29/04-29-06-428_512.gif" alt="Loading..." />
</div>
<script>
function showLoader() {
    document.getElementById('loader').style.display = 'block';
}
</script>
                <?php }
                $arrforfilter = array();
                if($agentId){
                    $arrforfilter = array('aid'=>$agentId);
                }
                function adarshArrayManage($arr,$add=null){
                    if($add){
                        $arr['aid'] = $add;
                    }
                    
                    return $arr;
                }
                ?>
                <?php if($level == 1 || $level == 0){ ?>
                <div style="border: none;" class="card-body">
                    <div class="page-header">
                        <h4 class="page-title" style="font-size: 1.5rem">
                            <span class="page-title-icon bg-gradient-primary text-white mr-2">
                                <i class="mdi mdi-home"></i></span> <?php echo $level == 2 ? "Welcome to Agent": "Dashboard" ?>
                        </h4>
                    </div>
                    <div class="row pt-2">
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-danger card-img-holder text-white">
                                <a href="<?= base_url('admin/all_users') ?>" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Users</h5>
                                        <h4 style='color:snow;'>+ <?= 
                                        $this->Crud_model->fetch('users', $arrforfilter)->num_rows(); ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-success card-img-holder text-white">
                                <a href="<?= base_url('admin/pending_req') ?>" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Pending Payment Request</h5>
                                        <h4 style='color:snow;'>+ <?= $this->Crud_model->fetch('payment_request', adarshArrayManage(array('status' => 0, 'type' => 1),$agentId))->num_rows(); ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <a href="<?= base_url('admin/pending_withdraw') ?>" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Pending Withdrawal Request</h5>
                                        <h4 style='color:snow;'>+ <?= $this->Crud_model->fetch('payment_request', adarshArrayManage(array('status' => 0, 'type' => 2),$agentId))->num_rows(); ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-info card-img-holder text-white">
                                <a href="<?= base_url('admin/pending_withdraw') ?>" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Pending Withdrawal Request</h5>
                                        <h4 style='color:snow;'>+ <?= $this->Crud_model->fetch('payment_request', adarshArrayManage(array('status' => 0, 'type' => 2),$agentId))->num_rows(); ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Payment Accept Amount</h5>
                                        <?php $payment_accept_amount_today = $this->db->select_sum('amount')->get_where('payment_request', adarshArrayManage(array('status' => 1, 'type' => 1, 'date' => date("Y-m-d")),$agentId) ); ?>
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount_today->row('amount') == "" ? 0 : $payment_accept_amount_today->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Total Kamm</h5>
                                        <?php $payment_accept_amount_todays = $this->db->select_sum('money')->get_where('game_bet', adarshArrayManage(array('date(created_at)' => date("Y-m-d")),$agentId) ); ?>
                                        
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount_todays->row('money') == "" ? 0 : $payment_accept_amount_todays->row('money') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Total DENA</h5>
                                        <?php $payment_accept_amount_todayss = $this->db->select_sum('add_amount')->get_where('transaction_history', array('date' => date("Y-m-d"),'create_game_id!='=>'') ); ?>
                                        
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount_todayss->row('add_amount') == "" ? 0 : $payment_accept_amount_todayss->row('add_amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Cancel Kamm</h5>
                                        <?php $payment_accept_amount_todays = $this->db->select_sum('money')->get_where('game_bet', adarshArrayManage(array('date(created_at)' => date("Y-m-d"), 'cancel_at !='=> ''),$agentId) ); ?>
                                        
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount_todays->row('money') == "" ? 0 : $payment_accept_amount_todays->row('money') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Withdrawal Accept Amount</h5>
                                        <?php $payment_withdrawal_amount_today = $this->db->select_sum('amount')->get_where('payment_request', adarshArrayManage(array('status' => 1, 'type' => 2, 'date' => date("Y-m-d")),$agentId)); ?>
                                        <h4 style='color:snow;'>+ <?= $payment_withdrawal_amount_today->row('amount') == "" ? 0 : $payment_withdrawal_amount_today->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Today Profit</h5>
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount_today->row('amount') - $payment_withdrawal_amount_today->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Payment Accept Amount</h5>
                                        <?php $payment_accept_amount = $this->db->select_sum('amount')->get_where('payment_request', adarshArrayManage(array('status' => 1, 'type' => 1),$agentId)); ?>
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Withdrawal Accept Amount</h5>
                                        <?php $payment_withdrawal_amount = $this->db->select_sum('amount')->get_where('payment_request', adarshArrayManage(array('status' => 1, 'type' => 2),$agentId)); ?>
                                        <h4 style='color:snow;'>+ <?= $payment_withdrawal_amount->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="col-md-4 stretch-card grid-margin">
                            <div class="card bg-gradient-primary card-img-holder text-white">
                                <a href="#" style="text-decoration: none;">
                                    <div class="card-body" style="padding: 0%">
                                        <img src="/assets/images/circle.svg" class="card-img-absolute" alt="circle-image" />
                                        <h5 class="font-weight-normal mb-3 text-white">Total Profit</h5>
                                        <h4 style='color:snow;'>+ <?= $payment_accept_amount->row('amount') - $payment_withdrawal_amount->row('amount') ?></h4>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <?php } ?>
                <h4 class="mb-4">Running Game</h4>
                <div class="scroll">
                    <table class="table table-striped table-bordered">
                        <thead class="table_head">
                            <tr>
                                <th>S no.</th>
                                <th>Game Name</th>
                                <th>Start Date &amp; Time</th>
                                <th>End Date &amp; Time</th>
                                <th>Result Date &amp; Time</th>
                                <th>Total Bid Amount</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;
                            $this->db->select('cg.*, g.game_name');
                            $this->db->from('create_game cg');
                            $this->db->join('game g', 'g.id = cg.game_id', 'left');
                            $this->db->where('cg.status', 0);
                            $this->db->order_by('cg.end_date', 'DESC');
                            $this->db->order_by('cg.end_time', 'DESC');
                            $this->db->order_by('cg.id', 'DESC');
                            $data = $this->db->get();
                            foreach ($data->result() as $row) :
                                $startTs = strtotime(trim($row->start_date . ' ' . $row->start_time));
                                $endTs   = strtotime(trim($row->end_date . ' ' . $row->end_time));
                                $isOvernight = ($row->end_date > $row->start_date);

                                // Latest declared result for this session (or latest declared for this game)
                                $declaredRes = $this->db->order_by('id', 'DESC')->limit(1)->get_where('game_result', array('create_game_id' => $row->id))->row();
                                if (!$declaredRes) {
                                    $declaredRes = $this->db->order_by('id', 'DESC')->limit(1)->get_where('game_result', array('game_id' => $row->game_id))->row();
                                }

                                // Accurate Total Bid Amount (active non-cancelled bets only)
                                $this->db->select('COALESCE(SUM(CAST(game_bet.money AS DECIMAL(12,2))), 0) as total_bet_money', false);
                                $this->db->from('game_bet');
                                $this->db->where('game_bet.game_id', $row->id);
                                $this->db->where("(game_bet.cancel_at IS NULL OR game_bet.cancel_at = '')", null, false);
                                $this->db->where('game_bet.status !=', '2');
                                if ($agentId) {
                                    $this->db->where('game_bet.aid', $agentId);
                                }
                                $result = $this->db->get()->row();
                                $totalBidAmt = ($result && $result->total_bet_money > 0) ? $result->total_bet_money : 0;
                            ?>
                                <tr>
                                    <td><?= $i++; ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($row->game_name ?? 'N/A'); ?></strong>
                                        <?php if ($isOvernight): ?>
                                            <span class="badge badge-info ml-1" style="font-size:10px;">Next Day End</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $startTs ? date('d M Y, h:i A', $startTs) : $row->start_date; ?></td>
                                    <td><?= $endTs ? date('d M Y, h:i A', $endTs) : $row->end_date; ?></td>
                                    <td>
                                        <?php if ($declaredRes && !empty($declaredRes->date)):
                                            $resTs = strtotime(trim($declaredRes->date . ' ' . ($declaredRes->time ?? '00:00:00')));
                                        ?>
                                            <span><?= $resTs ? date('d M Y, h:i A', $resTs) : $declaredRes->date; ?></span>
                                            <span class="badge badge-success ml-1">#<?= str_pad($declaredRes->number, 2, '0', STR_PAD_LEFT); ?></span>
                                        <?php elseif (!empty($row->result_date)):
                                            $schedResTs = strtotime(trim($row->result_date . ' ' . ($row->result_time ?? '00:00:00')));
                                        ?>
                                            <span><?= $schedResTs ? date('d M Y, h:i A', $schedResTs) : $row->result_date; ?></span>
                                            <span class="badge badge-warning ml-1">Scheduled</span>
                                        <?php else: ?>
                                            <span class="text-muted">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong>₹<?= number_format((float)$totalBidAmt, 2); ?></strong></td>
                                    <td><a href="<?= base_url('admin/game_details') ?>?game_id=<?= $row->id ?>">
                                            <i id="<?= $row->id ?>" class="fa fa-gamepad" style="background-color: #f8a232; margin: 0px 2px;" data-toggl="tooltip" data-placement="top" title="Game Details"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>