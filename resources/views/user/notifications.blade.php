
@extends('layouts.portal')

@section('title', 'Notifications | Bantay Baybay')

@section('page')

<style>
    .notification-page {
        color: #123650;
    }

    .notification-heading {
        margin-bottom: 22px;
    }

    .notification-heading h1 {
        font-size: 26px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .notification-heading p {
        color: #71869a;
        font-size: 14px;
    }

    .notification-summary {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .notification-stat {
        background: white;
        border: 1px solid #dce8ed;
        border-radius: 13px;
        padding: 17px 20px;
        flex: 1;
        min-width: 150px;
    }

    .notification-stat span {
        display: block;
        color: #71869a;
        font-size: 13px;
    }

    .notification-stat strong {
        display: block;
        font-size: 25px;
        color: #078b91;
        margin-top: 5px;
    }

    .notification-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 15px;
    }

    .notification-toolbar h3 {
        font-size: 18px;
        font-weight: 800;
    }

    .mark-all-btn {
        border: 1px solid #118e96;
        background: white;
        color: #118e96;
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .mark-all-btn:hover {
        background: #eaf8f8;
    }

    .notification-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .notification-item {
        background: white;
        border: 1px solid #dce8ed;
        border-radius: 13px;
        padding: 18px;
        display: flex;
        gap: 15px;
        align-items: flex-start;
        transition: .2s;
    }

    .notification-item.unread {
        border-left: 4px solid #11969d;
        background: #fbffff;
    }

    .notification-item.read {
        opacity: .75;
    }

    .notification-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 19px;
    }

    .icon-report {
        background: #e0f5f3;
        color: #078b91;
    }

    .icon-alert {
        background: #fff0d8;
        color: #d58b12;
    }

    .icon-warning {
        background: #ffe7e7;
        color: #df4b52;
    }

    .icon-resolved {
        background: #e5f5e8;
        color: #26934a;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-content h4 {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 5px;
        color: #153b54;
    }

    .notification-content p {
        font-size: 13px;
        color: #647c8e;
        line-height: 1.6;
        margin-bottom: 7px;
    }

    .notification-time {
        font-size: 11px;
        color: #91a1ad;
    }

    .notification-type {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 4px 8px;
        border-radius: 20px;
        margin-bottom: 7px;
        background: #e7f5f5;
        color: #087f85;
    }

    .notification-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .notification-actions button {
        background: transparent;
        border: none;
        color: #078b91;
        cursor: pointer;
        font-size: 11px;
        font-weight: 700;
    }

    .unread-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #11969d;
        margin-top: 6px;
    }

    .notification-empty {
        display: none;
        background: white;
        padding: 35px;
        border-radius: 13px;
        text-align: center;
        color: #71869a;
    }

    @media(max-width: 600px) {
        .notification-item {
            padding: 13px;
            gap: 10px;
        }
    }
</style>

<div class="notification-page">

    <!-- PAGE HEADING -->
    <div class="notification-heading">
        <h1>Notifications</h1>
        <p>Stay updated with your reports and important coastal announcements.</p>
    </div>

    <!-- SUMMARY -->
    <div class="notification-summary">

        <div class="notification-stat">
            <span>Total Notifications</span>
            <strong id="totalNotifications">4</strong>
        </div>

        <div class="notification-stat">
            <span>Unread Notifications</span>
            <strong id="unreadNotifications">3</strong>
        </div>

    </div>

    <!-- NOTIFICATION LIST -->
    <div class="panel">

        <div class="notification-toolbar">
            <h3>Recent Notifications</h3>

            <button class="mark-all-btn"
                    type="button"
                    onclick="markAllRead()">
                ✓ Mark All as Read
            </button>
        </div>

        <div class="notification-list" id="notificationList">

            <!-- REPORT SUBMITTED -->
            <div class="notification-item unread">

                <div class="notification-icon icon-report">📄</div>

                <div class="notification-content">
                    <span class="notification-type">Report Update</span>

                    <h4>Incident Report Submitted</h4>

                    <p>
                        Your coastal incident report has been successfully submitted.
                        Our team will review the information you provided.
                    </p>

                    <span class="notification-time">Today • Report Confirmation</span>
                </div>

                <div class="notification-actions">
                    <span class="unread-dot"></span>
                    <button onclick="markRead(this)">Mark Read</button>
                </div>

            </div>

            <!-- REPORT STATUS -->
            <div class="notification-item unread">

                <div class="notification-icon icon-alert">🔍</div>

                <div class="notification-content">
                    <span class="notification-type">Report Status</span>

                    <h4>Report Under Review</h4>

                    <p>
                        Your submitted illegal fishing report is now being
                        reviewed by the authorized personnel.
                    </p>

                    <span class="notification-time">Recent • Report Status</span>
                </div>

                <div class="notification-actions">
                    <span class="unread-dot"></span>
                    <button onclick="markRead(this)">Mark Read</button>
                </div>

            </div>

            <!-- COASTAL ALERT -->
            <div class="notification-item unread">

                <div class="notification-icon icon-warning">⚠️</div>

                <div class="notification-content">
                    <span class="notification-type">Coastal Alert</span>

                    <h4>Red Tide Advisory</h4>

                    <p>
                        Residents in affected coastal areas are advised
                        to avoid harvesting and consuming shellfish.
                        Follow official local announcements.
                    </p>

                    <span class="notification-time">Recent • Community Advisory</span>
                </div>

                <div class="notification-actions">
                    <span class="unread-dot"></span>
                    <button onclick="markRead(this)">Mark Read</button>
                </div>

            </div>

            <!-- SAFETY REMINDER -->
            <div class="notification-item read">

                <div class="notification-icon icon-resolved">✓</div>

                <div class="notification-content">
                    <span class="notification-type">Safety Reminder</span>

                    <h4>Protect Our Coastal Community</h4>

                    <p>
                        Always report illegal fishing activities and
                        coastal hazards. Do not put yourself in danger
                        when gathering evidence.
                    </p>

                    <span class="notification-time">Community Reminder</span>
                </div>

                <div class="notification-actions">
                    <button onclick="markRead(this)">Mark Read</button>
                </div>

            </div>

        </div>

        <div class="notification-empty" id="notificationEmpty">
            <h3>No notifications found</h3>
            <p>There are currently no notifications to display.</p>
        </div>

    </div>

</div>

<script>
    function updateNotificationCount() {
        const items = document.querySelectorAll('.notification-item');
        const unread = document.querySelectorAll('.notification-item.unread');

        document.getElementById('totalNotifications').textContent = items.length;
        document.getElementById('unreadNotifications').textContent = unread.length;

        document.getElementById('notificationEmpty').style.display =
            items.length === 0 ? 'block' : 'none';
    }

    function markRead(button) {
        const item = button.closest('.notification-item');

        item.classList.remove('unread');
        item.classList.add('read');

        const dot = item.querySelector('.unread-dot');

        if (dot) {
            dot.remove();
        }

        button.remove();

        updateNotificationCount();
    }

    function markAllRead() {
        document.querySelectorAll('.notification-item').forEach(item => {
            item.classList.remove('unread');
            item.classList.add('read');

            const dot = item.querySelector('.unread-dot');
            if (dot) dot.remove();

            const button = item.querySelector('.notification-actions button');
            if (button) button.remove();
        });

        updateNotificationCount();
    }

    updateNotificationCount();
</script>

@endsection
