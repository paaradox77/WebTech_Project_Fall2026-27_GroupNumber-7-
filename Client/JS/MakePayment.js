"use strict";

var paymentForm = document.getElementById("paymentForm");
var paymentOrder = document.getElementById("paymentOrder");
var paymentAmount = document.getElementById("paymentAmount");
var paymentMethod = document.getElementById("paymentMethod");
var mobilePaymentNumber = document.getElementById("mobilePaymentNumber");
var submitPayment = document.getElementById("submitPayment");
var paymentResult = document.getElementById("paymentResult");
var paymentOrderDetails = document.getElementById("paymentOrderDetails");

function currentPaymentClient() {
    var session = readStorage("sb_client_session", null);
    if (!session) {
        try { session = JSON.parse(sessionStorage.getItem("sb_client_session") || "null"); }
        catch (error) { session = null; }
    }
    var clients = readStorage("sb_clients", []);
    if (!session || session.role !== "Client" || !Array.isArray(clients)) return null;
    return clients.find(function (client) { return client.id === session.clientId && client.status !== "Suspended"; }) || null;
}

function getPaymentOrders() {
    var orders = readStorage("sb_orders", []);
    return Array.isArray(orders) ? orders : [];
}

function getTransactions() {
    var records = readStorage("sb_transactions", []);
    return Array.isArray(records) ? records : [];
}

function availablePaymentOrders() {
    var client = currentPaymentClient();
    if (!client) return [];
    var records = getTransactions();
    return getPaymentOrders().filter(function (order) {
        return order.clientId === client.id && order.status !== "Cancelled" && order.paymentStatus !== "Paid" &&
            !records.some(function (record) { return record.orderId === order.id && record.status === "Simulated Paid"; });
    });
}

function chosenPaymentOrder() {
    return availablePaymentOrders().find(function (order) { return order.id === paymentOrder.value; }) || null;
}

function fillPaymentOrders() {
    var orders = availablePaymentOrders();
    var previousValue = paymentOrder.value;
    paymentOrder.length = 1;
    orders.forEach(function (order) {
        var option = document.createElement("option");
        option.value = order.id;
        option.textContent = order.projectTitle;
        paymentOrder.appendChild(option);
    });
    paymentOrder.value = orders.some(function (order) { return order.id === previousValue; }) ? previousValue : "";
    submitPayment.disabled = orders.length === 0;
    updateOrderDetails();
}

function updateOrderDetails() {
    var order = chosenPaymentOrder();
    paymentOrderDetails.hidden = !order;
    if (order) {
        paymentOrderDetails.textContent = order.projectTitle + " · " + order.freelancerName;
        paymentAmount.value = String(order.amount);
    } else {
        paymentAmount.value = "";
    }
}

function saveSilently(key, value) {
    try {
        localStorage.setItem(key, JSON.stringify(value));
        return true;
    } catch (error) {
        return false;
    }
}

paymentOrder.addEventListener("change", updateOrderDetails);

paymentForm.addEventListener("submit", function (event) {
    event.preventDefault();
    var client = currentPaymentClient();
    var order = chosenPaymentOrder();
    if (!client || !order || !paymentMethod.value || !mobilePaymentNumber.value.trim() ||
        !validatePhone(mobilePaymentNumber.value.trim())) return;

    var records = getTransactions();
    if (records.some(function (record) { return record.orderId === order.id && record.status === "Simulated Paid"; })) return;

    records.push({
        orderId: order.id,
        projectId: order.projectId,
        projectTitle: order.projectTitle,
        clientId: client.id,
        freelancerId: order.freelancerId,
        amount: Number(order.amount),
        method: paymentMethod.value,
        status: "Simulated Paid",
        createdAt: new Date().toISOString()
    });
    if (!saveSilently("sb_transactions", records)) return;

    var allOrders = getPaymentOrders();
    allOrders.forEach(function (item) {
        if (item.id === order.id) item.paymentStatus = "Paid";
    });
    if (!saveSilently("sb_orders", allOrders)) return;

    paymentForm.reset();
    paymentResult.textContent = "Payment confirmed.";
    paymentResult.hidden = false;
    fillPaymentOrders();
});

paymentForm.addEventListener("reset", function () {
    paymentResult.hidden = true;
    window.setTimeout(updateOrderDetails, 0);
});

fillPaymentOrders();
