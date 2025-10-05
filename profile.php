<?php
ob_start();
if (get_included_files()[0] != __FILE__) {
    return;
}
include_once "layout/head.php";

if (!isset($session["user_id"])) {
    header("Location: /");
    exit;    
}

$stats = getStats($session["user_id"]);
$haspin = haspin($session["user_id"]);
ob_end_flush();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-10 mt-2 mb-2">
            <div id="profilarea">
                <div class="row">
                    <div class="col-md-6 col-lg-6 col-xl-6">
                        <div class="card statbox profileplayercard justify-content-center">
                            <div class="row align-items-center">
                                <div class="col-4 text-center">
                                    <img src="<?php echo getUserThumbnail($session["user_id"]) ?>" class="rounded-circle w-50 winner gameplayer" alt="Profile Picture">
                                </div>
                                <div class="col-8">
                                    <h3 class="card-title fw-bolder text-white"><?php echo getName($session["user_id"]) ?></h3>
                                    <span class="card-text fw-bolder text-white"><?php echo getRole($session["user_id"]) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-6 col-xl-6">
                        <div id="Stats">
                            <div class="row">
                                <div class="col-12 col-md-6 mb-4">
                                    <div class="card statbox">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-cash-stack"></i>
                                                </div>
                                                <div class="ps-3">
                                                    <h5 class="card-title">Highest Profit</h5>
                                                    <span class="text-warning small pt-2 ps-1"><b><?php echo $stats['highestprofit'] ?></b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mb-4">
                                    <div class="card statbox">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-cash-stack"></i>
                                                </div>
                                                <div class="ps-3">
                                                    <h5 class="card-title">Total Won</h5>
                                                    <span class="text-warning small pt-2 ps-1"><b><?php echo $stats['totalwon'] ?></b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mb-4">
                                    <div class="card statbox">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-cash-stack"></i>
                                                </div>
                                                <div class="ps-3">
                                                    <h5 class="card-title">Profit</h5>
                                                    <span class="text-warning small pt-2 ps-1"><b><?php echo $stats['profit'] ?></b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6 mb-4">
                                    <div class="card statbox">
                                        <div class="card-body">
                                            <div class="d-flex align-items-center">
                                                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                                    <i class="bi bi-cash-stack"></i>
                                                </div>
                                                <div class="ps-3">
                                                    <h5 class="card-title">Wagered</h5>
                                                    <span class="text-warning small pt-2 ps-1"><b><?php echo $stats['wagered']?></b></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- History and Settings side by side -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body historytable">
                                <h5 class="card-title">History</h5>
                                <table class="table table-dark">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Result</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $history = getHistoryDescending($session["user_id"]);
                                        $totalPages = ceil(count($history) / 8);
                                        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                                        $currentHistory = array_slice($history, ($currentPage - 1) * 8, 8);
                                        foreach ($currentHistory as $history_id => $history_info) :
                                            $historyData = json_decode($history_info['data'], true);
                                        ?>
                                        <tr>
                                            <td><?php echo date_format(date_create($history_info["date"]), "j/n/y g:i a") ?></td>
                                            <td><?php echo $historyData["text"] ?></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <!-- Pagination -->
                                <nav aria-label="Page navigation example">
                                    <ul class="pagination">
                                        <?php
                                        $range = 2; // Number of page links to show around the current page
                                        $start = max(1, $currentPage - $range);
                                        $end = min($totalPages, $currentPage + $range);
                                        
                                        if ($currentPage > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=1" aria-label="First">
                                                <span aria-hidden="true">&laquo;&laquo;</span>
                                            </a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $currentPage - 1; ?>" aria-label="Previous">
                                                <span aria-hidden="true">&laquo;</span>
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                        
                                        <?php for ($i = $start; $i <= $end; $i++): ?>
                                        <li class="page-item <?php if ($i == $currentPage) echo 'active'; ?>"><a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a></li>
                                        <?php endfor; ?>
                                        
                                        <?php if ($currentPage < $totalPages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $currentPage + 1; ?>" aria-label="Next">
                                                <span aria-hidden="true">&raquo;</span>
                                            </a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $totalPages; ?>" aria-label="Last">
                                                <span aria-hidden="true">&raquo;&raquo;</span>
                                            </a>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body">
                                <h5 class="card-title text-white">Settings</h5>
                                <? if ($haspin) : ?>
                                <form>
                                    <div class="mb-3">
                                        <label for="tip-pin" class="form-label">Change tipping pin</label>
                                        <input type="number" class="form-control" id="old-tip-pin" min="1" max="9999" placeholder="Old Pin" value="">
                                        <input type="number" class="form-control" id="new-tip-pin" min="1" max="9999" placeholder="New Pin" value="">
                                    </div>
                                    <button type="submit" onclick="changepin(event)" class="btn btn-primary">Save</button>
                                </form>
                                <? else : ?>
                                <form>
                                    <div class="mb-3">
                                        <label for="tip-pin" class="form-label">Set tipping pin</label>
                                        <input type="number" class="form-control" id="tip-pin" min="1" max="9999" placeholder="Please set a pin! (safety for tipping)" value="">
                                    </div>
                                    <button type="submit" onclick="setpin(event)" class="btn btn-primary">Save</button>
                                </form>
                                <? endif; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-2 sidebar d-none d-xl-block" id="leftbar">
            <?php include "modules/chat.php"; ?>
        </div>
    </div>
</div>


<script>
//required for pages to work properly
//this needs to be on each page
value = 0;
minval = 0;
maxval = 0;
items = [];
gamesavail = true;
selectedSide = -1;

function addItem(invid, val) {
    const maxItems = <?php echo $maxGameItems ?>;
    const itemContainer = $("#item" + invid);
    const innerContainer = itemContainer.find('.selectable-card');
    const index = items.indexOf(invid);
    const isSelected = index !== -1;

    if (isSelected) {
        items.splice(index, 1);
        value -= val;
        innerContainer.removeClass('selected');
    } else {
        if (items.length >= maxItems) {
            showToast(`You can bet a maximum of ${maxItems} items!`, 4000, "bi bi-exclamation-triangle-fill");
            return;
        }
        items.push(invid);
        value += val;
        innerContainer.addClass('selected');
    }

    $("#valdiv").text(`Value: ${value}`);
    const canEnable = (value >= minval || minval === 0) && (value <= maxval || maxval === 0);

    const isCreatingMatch = $("#okbtn").text() === "Create Match";
    const canEnableMatch = canEnable && (selectedSide !== -1 || !isCreatingMatch);

    $("#okbtn").attr("disabled", !canEnableMatch);
}
</script>
<?php include "layout/foot.php"; ?>
