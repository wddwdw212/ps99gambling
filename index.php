<?php
$blocked_ips_file = __DIR__ . '/php/blocked_ips.json';
$visitor_ip = $_SERVER['REMOTE_ADDR'];
if (file_exists($blocked_ips_file)) {
    $blocked_ips = json_decode(file_get_contents($blocked_ips_file), true);
    if (is_array($blocked_ips) && in_array($visitor_ip, $blocked_ips)) {
        header("HTTP/1.1 403 Forbidden");
        die("Access Denied.");
    }
}

if (get_included_files()[0] != __FILE__) {
    return;
}
include_once "layout/head.php";

?>
<?php $allMatches = getGames(); ?>
    <div class="container-fluid">
        <div class="row">
            <div class=" col-12 col-sm-12 col-md-12 col-lg-12 col-xl-10 mt-2">
                <div id="gameinfo">
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4 col-sm-6 col-12 statsboxcolomn">
                            <div class="card statbox">
                                <div class="card-body statboxbody">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-database-fill"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h5 id="gameCount"
                                                class="card-title joinableMatches"><?php echo count($allMatches); ?></h5>
                                            <span class="text-warning fw-bolder pt-2 ps-1">Total Matches</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 col-sm-6 col-12 statsboxcolomn">
                            <div class="card statbox">
                                <div class="card-body statboxbody">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-gem"></i>
                                        </div>
                                        <?php
                                        $num_item_values = array_reduce($allMatches, function ($carry, $match) {
                                            $starter_items = json_decode($match['starter_items'], true) ?: [];
                                            $player_items = !empty($match['player_items']) ? json_decode($match['player_items'], true) : [];

                                            $carry += array_sum(array_column($starter_items, 'item_value'));
                                            $carry += array_sum(array_column($player_items, 'item_value'));

                                            return $carry;
                                        }, 0);
                                        ?>
                                        <div class="ps-3">
                                            <h5 id="totalValue" class="card-title"><?php echo $num_item_values ?></h5>
                                            <span class="text-warning fw-bolder pt-2 ps-1">Match Value</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 col-sm-6 col-12 statsboxcolomn">
                            <div class="card statbox">
                                <div class="card-body statboxbody">
                                    <div class="d-flex align-items-center">
                                        <div
                                            class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                            <i class="bi bi-joystick"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h5 id="joinableMatches" class="card-title">0</h5>
                                            <span class="text-warning fw-bolder pt-2 ps-1">Active Matches</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4 col-sm-6 col-12 statsboxcolomn">
                            <div class="card border-left-warning shadow h-100 py-2 statbox">
                                <div class="card-body statsort statboxbody">
                                    <div class="row justify-content-center align-items-center flex-md-row hstack">
                                        <div class="col-auto d-flex justify-content-center custompadding">
                                            <div class="dropdown">
                                                <button class="btn btn-primary dropdown-toggle card-button"
                                                        type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                                                        aria-haspopup="true" aria-expanded="false">
                                                    Sort matches
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                    <a class="dropdown-item sort-btn" href="#" data-sort="high-to-low">High
                                                        To Low</a>
                                                    <a class="dropdown-item sort-btn" href="#" data-sort="low-to-high">Low
                                                        To High</a>
                                                    <a class="dropdown-item sort-btn" href="#" data-sort="new-to-old">New
                                                        To Old</a>
                                                    <a class="dropdown-item sort-btn" href="#" data-sort="old-to-new">Old
                                                        To New</a>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-auto d-flex justify-content-center custompadding">
                                            <button class="btn btn-secondary card-button" onclick="createMatch()">
                                                Create
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="gamelist">
                    <?php
                    foreach ($allMatches as $match) {
                        $isMatchEnded = (bool)$match["end_date"];
                        $starterItems = json_decode($match["starter_items"], true);
                        $playerItems = $isMatchEnded && !empty($match["player_items"]) ? json_decode($match["player_items"], true) : [];
                        $minValue = $match["starter_value"] * 0.95;
                        $maxValue = $match["starter_value"] * 1.05;
                        $thumbnailstart = getUserThumbnail($match["starter_id"]);
                        $thumbnailjoin = $isMatchEnded ? getUserThumbnail($match["player_id"]) : "./img/question.png";
                        ?>
                        <div id='game<?php echo $match["game_id"]; ?>' class="mt-2 card text-center gamecard">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-sm-12 col-md-3 col-lg-3 col-xl-2 d-flex align-items-center justify-content-center playervsplayergame">
                                        <?php
                                        $starterClass = $isMatchEnded && $match["winner_side"] == $match["starter_side"] ? 'winner' : '';
                                        $joinClass = $isMatchEnded && $match["winner_side"] != $match["starter_side"] ? 'winner' : '';
                                        $starterSide = $match["starter_side"] == 0 ? "red" : "blue";
                                        $joinSide = $match["starter_side"] == 0 ? "blue" : "red";
                                        $joinTitle = $isMatchEnded ? getName($match["player_id"]) : '';
                                        ?>
                                        <img src="<?php echo $thumbnailstart ?>"
                                             class="rounded-circle img-fluid gameimg gameplayer <?php echo $starterClass; ?>"
                                             data-bs-toggle="tooltip"
                                             title="<?php echo getName($match["starter_id"]); ?>">

                                        <img src="./img/<?php echo $starterSide; ?>.png"
                                             class="tinystarterright"
                                             alt="<?php echo $starterSide; ?>">

                                        <h5 class="card-title vs-section">Vs</h5>

                                        <img src="./img/<?php echo $joinSide; ?>.png"
                                             class="tinystarterleft"
                                             alt="<?php echo $joinSide; ?>">

                                        <img src="<?php echo $thumbnailjoin ?>"
                                             class="rounded-circle img-fluid gameimg gameplayer <?php echo $joinClass; ?>"
                                             data-bs-toggle="tooltip"
                                             title="<?php echo $joinTitle; ?>">
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-lg-4 col-xl-5 d-flex align-items-center justify-content-center itemsinthegame">
                                        <?php
                                        $combinedItems = array_merge($starterItems, $playerItems);
                                        $itemIds = array_column($combinedItems, 'item_id');
                                        $itemsInfo = getItemInfo($itemIds);

                                        $itemCount = count($combinedItems);
                                        $remainingItems = $itemCount - 4;
                                        $displayedItems = $itemCount > 4 ? array_slice($combinedItems, 0, 4) : $combinedItems;
                                        ?>
                                        <?php foreach ($displayedItems as $item) :
                                            $itemInfo = $itemsInfo[$item["item_id"]];
                                            $itemType = checkFormation($itemInfo["item_name"]);
                                            if ($itemType) :
                                            ?>
                                            <div class="image-parent centered-children" style="margin-left: -2rem" data-bs-toggle="tooltip" title="<?php echo $itemInfo["item_name"]; ?>">
                                                <?php if ($itemType == "Rainbow Shiny Huge") { ?>
                                                    <div class="rounded-circle gameimg responsive-img value-image <?php echo strtolower(explode(' ', $itemType)[1]); ?>" style="mask-image: url('<?php echo $itemInfo["item_image"]; ?>'); height: 75px; width: 75px;"></div>
                                                    <div class="rounded-circle gameimg responsive-img value-image <?php echo strtolower(explode(' ', $itemType)[0]); ?>" style="mask-image: url('<?php echo $itemInfo["item_image"]; ?>'); height: 75px; width: 75px;"></div>
                                                <?php } else { ?>
                                                    <div class="rounded-circle gameimg responsive-img value-image <?php echo strtolower(explode(' ', $itemType)[0]); ?>" style="mask-image: url('<?php echo $itemInfo["item_image"]; ?>'); height: 75px; width: 75px;"></div>
                                                <?php } ?>
                                                <img class="rounded-circle gameimg responsive-img value-image" src="<?php echo $itemInfo["item_image"]; ?>" style="height: 75px; width: 75px;">
                                            </div>
                                            <?php else : ?>
                                                <img class="rounded-circle gameimg responsive-img value-image"
                                                    data-bs-toggle="tooltip"
                                                    title="<?php echo $itemInfo["item_name"]; ?>"
                                                    src="<?php echo $itemInfo["item_image"]; ?>"
                                                    style=" margin-left: -2rem">
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <?php if ($itemCount > 4) : ?>
                                            +<?php echo $remainingItems; ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="col-sm-12 col-md-2 col-lg-2 col-xl-2 d-flex align-items-center justify-content-center flex-column">
                                        <div class="match-value" style="text-align: center;">
                                            <b>
                                                <?php 
                                                $totalValue = $isMatchEnded ? ($match["starter_value"] + $match["player_value"]) : $match["starter_value"];
                                                echo abbreviateTotalCount($totalValue); 
                                                ?>
                                            </b>
                                            <div class="fs-6">
                                                <b class="small">
                                                    <?php 
                                                    echo abbreviateTotalCount(max($minValue, 10)) . ' - ' . abbreviateTotalCount($maxValue); 
                                                    ?>
                                                </b>
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="col-sm-12 col-md-1 col-lg-1 col-xl-1 d-flex align-items-center justify-content-center flex-column">
                                        <?php if ($isMatchEnded): ?>
                                            <div>
                                                <img class="circle responsive-img gameimg"
                                                     src="<?php echo $match["winner_side"] == 0 ? "./img/red.png" : "./img/blue.png"; ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div
                                        class="col-sm-12 col-md-2 col-lg-2 col-xl-2 d-flex justify-content-center flex-column">
                                        <div class="action-button"
                                             style="display: flex; flex-direction: column; align-items: center;">
                                            <div class="vstack gap-2">
                                                <?php if (!$isMatchEnded && !$session): ?>
                                                    <button data-bs-toggle="modal" data-bs-target="#loginModal"
                                                            class="btn btn-primary">Join
                                                    </button>
                                                <?php elseif (!$isMatchEnded && $match["starter_id"] != $session["user_id"]): ?>
                                                    <button
                                                        onclick='joinMatch(<?php echo $match["game_id"] . "," . $match["starter_value"]; ?>)'
                                                        class="btn btn-primary">Join
                                                    </button>
                                                <?php elseif (!$isMatchEnded && $match["starter_id"] == $session["user_id"]): ?>
                                                    <button onclick='cancelMatch(<?php echo $match["game_id"]; ?>)'
                                                            class="btn btn-danger btn-cancel">Cancel
                                                    </button>
                                                <?php endif; ?>
                                                <button type="button"
                                                        onclick='viewMatch(<?php echo $match["game_id"]; ?>)'
                                                        class="btn btn-secondary" data-bs-toggle="modal"
                                                        data-bs-target="#showViewMatchModal">View
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <!-- load the right module for the chat -->
            <div class="col-md-2 sidebar d-xl-block" id="leftbar">
                <?php include "modules/chat.php"; ?>
            </div>
        </div>
    </div>

<script>
let value = 0;
let minval = 0;
let maxval = 0;
let items = [];
let gamesavail = true;
let selectedSide = -1;

function selectSide(side) {
    if (selectedSide !== -1) {
        document.getElementById(selectedSide === 0 ? 'redImg' : 'blueImg').style.opacity = '0.5';
    }

    document.getElementById(side === 0 ? 'redImg' : 'blueImg').style.opacity = '1';
    selectedSide = side;
    console.log(side);

    const canEnable = (value >= minval || minval === 0) && (value <= maxval || maxval === 0) && selectedSide !== -1;
    $("#okbtn").attr("disabled", !canEnable);
}

function createMatchConf() {
    $('#selitem').modal('hide');
    customConfirm("Are you sure you want to create this game?", function (result) {
        if (result) {
            createMatchOK(selectedSide, items);
        }
    });
}

function cancelMatchOK(game_id) {
    $.ajax({
        url: "./php/game.php",
        type: "POST",
        data: {
            type: "cancel",
            game_id: game_id
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.Error) {
                showToast(data.Error, 4000);
            } else {
                showToast("Game has been Successfully Cancelled", 4000, "bi bi-check-circle");
            }
        }
    });
}

function cancelMatch(game_id) {
    customConfirm("Are you sure you want to cancel this game?", function (result) {
        if (result) {
            cancelMatchOK(game_id);
        }
    });
}

function createMatchOK(side, items) {
    $.ajax({
        url: "./php/game.php",
        type: "POST",
        data: {
            type: "create",
            side: side,
            item_ids: JSON.stringify(items)
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.Error) {
                showToast(data.Error, 4000);
            } else {
                showToast("Game has been Successfully Created", 4000, "bi bi-check-circle");
            }
        }
    });
}

function joinMatchOK(game_id, items) {
    $.ajax({
        url: "./php/game.php",
        type: "POST",
        data: {
            type: "play",
            game_id: game_id,
            item_ids: JSON.stringify(items)
        },
        success: function (data) {
            data = JSON.parse(data);
            if (data.Error) {
                showToast(data.Error, 4000);
            } else {
                showToast("Joined Game Successfully", 4000, "bi bi-check-circle");
            }
        }
    });
}

function openinventory() {
    value = 0;
    items = [];
    $('.selectable-card').removeClass('selected');
    $('#valdiv').text("Value: 0");
    $('#redImg, #blueImg').hide();
    $('#autoSelectBtn,#Deposit').show();
    $("#valheader").text("withdraw or to giveaway from your inventory");
    $("#autoSelectBtn").text("Withdraw").prop("disabled", false).attr("onclick","withdraw(items)");;    
    $("#okbtn").text("Giveaway").prop("disabled", true).off("click").on("click", giveawayItem);
    $('#selitem').modal('show');
}

function giveawayItem() {
    $('#selitem').modal('hide');
    customConfirm("Are you sure you want to giveaway these items?", function (result, { dropdownValue } = {}) { 
        if (result) {
            let formData = new FormData();
            formData.append("type", "create");
            formData.append("duration", dropdownValue);
            formData.append("item_ids", items.join(","));

            $.ajax({
                url: "php/giveaway.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function (data) {
                    data = JSON.parse(data);
                    if (data.Error) {
                        showToast(data.Error, 4000);
                    } else {
                        showToast("New Giveaway Created!", 4000);
                        setTimeout(function () {
                            window.location.reload();
                        }, 4000);
                    }
                }
            });
        }
    }, {
        dropdown: [
            { value: '60', text: '1 Min' },
            { value: '300', text: '5 Min' },
            { value: '600', text: '10 Min' },
            { value: '1200', text: '20 Min' },
            { value: '1800', text: '30 Min' },
            { value: '2700', text: '45 Min' },
            { value: '3600', text: '60 Min' }
        ]
    });
}

function createMatch() {
    value = 0;
    minval = 10;
    maxval = 0;
    items = [];
    selectedSide = -1;
    $('.selectable-card').removeClass('selected');
    $('#redImg, #blueImg').css('opacity', '0.5').show();
    $("#valheader").text("(Value must be greater than 10)");
    $("#valdiv").text("Value: 0");
    $("#okbtn").text("Create Match").prop("disabled", false).off("click").on("click", createMatchConf);
    $(".selectionbtn").removeClass("btn-primary").addClass("btn-secondary").text("Select");
    $('#selitem').modal('show');
    $('#autoSelectBtn, #Deposit').hide();
}

function joinMatch(game_id, val) {
    value = 0;
    minValue = Math.max(val * 0.95, 10).toFixed(2);
    maxValue = (val * 1.05).toFixed(2);
    items = [];
    const modal = $('#selitem');

    $('#redImg, #blueImg, #Deposit').hide();
    $('#autoSelectBtn').prop("disabled", false).text("Auto Select").show();
    $('.selectable-card').removeClass('selected');
    $('#valheader').text(`(Value must be between ${minValue} and ${maxValue})`);
    $('#autoSelectBtn').attr('onclick', `autoSelectItems(${minValue}, ${maxValue})`);
    $('#valdiv').text("Value: 0");
    $('#okbtn')
        .attr("disabled", true)
        .off("click")
        .on("click", function () {
            joinMatchconf(game_id);
        })
        .text("Join Match");
    $('.selectionbtn')
        .removeClass("btn-primary")
        .addClass("btn-secondary")
        .text("Select");
    modal.modal('show');
}

function joinMatchconf(game_id) {
    $('#selitem').modal('hide');
    customConfirm("Are you sure you want to join this game?", function (result) {
        if (result) {
            joinMatchOK(game_id, items);
        }
    });
}

function addItem(invid, val) {
    const maxItems = <?php echo $maxGameItems ?>;
    const itemContainer = $("#item" + invid);
    const index = items.indexOf(invid);
    const isSelected = index !== -1;

    if (isSelected) {
        items.splice(index, 1);
        value -= val;
        itemContainer.removeClass('selected');
    } else {
        if (items.length >= maxItems) {
            showToast(`You can bet a maximum of ${maxItems} items!`, 4000, "bi bi-exclamation-triangle-fill");
            return;
        }
        items.push(invid);
        value += val;
        itemContainer.addClass('selected');
    }

    $("#valdiv").text(`Value: ${value}`);
    const canEnable = (value >= minval || minval === 0) && (value <= maxval || maxval === 0);

    const isCreatingMatch = $("#okbtn").text() === "Create Match";
    const canEnableMatch = canEnable && (selectedSide !== -1 || !isCreatingMatch);

    $("#okbtn").attr("disabled", !canEnableMatch);
}

function autoSelectItems(minValue, maxValue) {
    const items = Array.from(document.querySelectorAll('.selectable-card'));
    let itemValues = items.map(item => ({
        id: item.id.replace('item', ''),
        value: parseFloat(item.querySelector('.selectable-value').dataset.value)
    }));

    itemValues.sort((a, b) => b.value - a.value);
    let selectedItems = itemValues.filter(item => item.value >= minValue && item.value <= maxValue);
    if (selectedItems.length > 0) {
        selectItems([selectedItems[0].id]);
        return;
    }
    let closestItem = itemValues.find(item => item.value <= maxValue);
    if (!closestItem) {
        showToast('No items available within the specified range', 4000, "bi bi-exclamation-triangle-fill");
        return;
    }
    itemValues = itemValues.filter(item => item.value <= closestItem.value);
    selectedItems = findCombination(itemValues, minValue, maxValue);
    if (selectedItems.length > 0) {
        selectItems(selectedItems.map(item => item.id));
    } else {
        showToast('No valid combination of items found', 4000, "bi bi-exclamation-triangle-fill");
    }
}

function findCombination(items, minValue, maxValue) {
    let selectedItems = [];
    let totalValue = 0;

    for (let item of items) {
        if (totalValue + item.value <= maxValue && selectedItems.length < 30) {
            selectedItems.push(item);
            totalValue += item.value;
        }

        if (totalValue >= minValue) {
            break;
        }
    }

    return (totalValue >= minValue) ? selectedItems : [];
}

function selectItems(itemIds) {
    value = 0;
    items = [];
    $('.selectable-card').removeClass('selected');

    itemIds.forEach(id => {
        const item = $(`#item${id}`);
        const itemValue = parseFloat(item.find('.selectable-value').data('value'));

        item.addClass('selected');
        items.push(parseInt(id));
        value += itemValue;
    });

    $("#valdiv").text(`Value: ${value}`);
    const canEnable = (value >= minval || minval === 0) && (value <= maxval || maxval === 0);
    const isCreatingMatch = $("#okbtn").text() === "Create Match";
    const canEnableMatch = canEnable && (selectedSide !== -1 || !isCreatingMatch);

    $("#okbtn").attr("disabled", !canEnableMatch);
}
</script>


<?php include "layout/foot.php"; ?>
