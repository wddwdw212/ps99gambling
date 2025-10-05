<?php
ob_start();
if (get_included_files()[0] != __FILE__) {
    return;
}

include_once "layout/head.php";

$userId = $session["user_id"] ?? null;
$userRank = checkUserRank($userId);
$userRole = getRole($userId, false);

if ($userId === null || $userRank !== 1 || $userRole !== 100) {
    header("Location: /");
    exit();
}
ob_end_flush();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12 col-xl-10 mt-2 mb-2">
            <div id="profilarea">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body">
                                <h5 class="card-title">Settings</h5>
                                <form id="settingsForm">
                                    <div class="form-group">
                                        <label for="games">Games</label>
                                        <select class="form-control" id="games" name="games">
                                            <option value="1">Enabled</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="tipping">Tipping</label>
                                        <select class="form-control" id="tipping" name="tipping">
                                            <option value="1">Enabled</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="giveaways">Giveaways</label>
                                        <select class="form-control" id="giveaways" name="giveaways">
                                            <option value="1">Enabled</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="withdraws">Withdraws</label>
                                        <select class="form-control" id="withdraws" name="withdraws">
                                            <option value="1">Enabled</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="maintenance">Maintenance</label>
                                        <select class="form-control" id="maintenance" name="maintenance">
                                            <option value="1">Enabled</option>
                                            <option value="0">Disabled</option>
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-primary" onclick="submitSettings()">Save Settings</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body">
                                <h5 class="card-title text-white">Item Dictionary</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Items onsite and Taxes side by side -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body historytable">
                                <h5 class="card-title">Items (onsite)</h5>
                                <div class="form-group">
                                    <input type="text" class="form-control" id="searchInput" placeholder="Search for pets...">
                                </div>
                                <table class="table table-dark">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody id="onsiteItemsTable">
                                        <!-- Data will be injected here -->
                                    </tbody>
                                </table>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination justify-content-center" id="paginationControls">
                                        <!-- Pagination controls will be injected here -->
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body">
                                <h5 class="card-title text-white">Taxes</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body deposit">
                                <h5 class="card-title">Deposit Requests</h5>
                                <div class="card-body deposits">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card statbox">
                            <div class="card-body withdraw">
                                <h5 class="card-title">Withdraw Requests</h5>
                                <div class="card-body withdraws" id="withdrawList">

                                </div>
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
let value = 0;
const minval = 0;
const maxval = 0;
const items = [];
let selectedSide = -1;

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
<script src="js/admin.js"></script>
<?php include "layout/foot.php"; ?>
