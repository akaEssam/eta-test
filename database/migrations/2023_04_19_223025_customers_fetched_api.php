<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CustomersFetchedApi extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users_fetched_api', function (Blueprint $table) {
            $table->id();
            $table->timestamp('created')->useCurrent();
            $table->timestamp('updated')->nullable();
            $table->timestamp('deleted')->nullable();
            $table->unsignedBigInteger('creatorid')->nullable();
            $table->string('email');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone')->nullable();
            $table->string('position')->nullable();
            $table->unsignedBigInteger('clientid')->nullable();
            $table->string('account_owner')->default('no');
            $table->string('primary_admin')->default('no');
            $table->string('avatar_directory')->nullable();
            $table->string('avatar_filename')->nullable();
            $table->string('type')->default('team');
            $table->string('status')->default('active');
            $table->unsignedBigInteger('role_id')->nullable();
            $table->timestamp('last_seen')->nullable();
            $table->string('theme')->default('default');
            $table->string('last_ip_address')->nullable();
            $table->string('social_facebook')->nullable();
            $table->string('social_twitter')->nullable();
            $table->string('social_linkedin')->nullable();
            $table->string('social_github')->nullable();
            $table->string('social_dribble')->nullable();
            $table->string('pref_language')->default('english');
            $table->string('pref_email_notifications')->default('yes');
            $table->string('pref_leftmenu_position')->default('open');
            $table->string('pref_statspanel_position')->default('collapsed');
            $table->string('pref_filter_own_tasks')->default('no');
            $table->string('pref_filter_own_projects')->default('yes');
            $table->string('pref_filter_show_archived_projects')->default('no');
            $table->string('pref_filter_show_archived_tasks')->default('no');
            $table->string('pref_filter_show_archived_leads')->default('no');
            $table->string('pref_filter_own_leads')->default('no');
            $table->string('pref_view_tasks_layout')->default('kanban');
            $table->string('pref_view_leads_layout')->default('list');
            $table->string('forgot_password_token')->nullable();
            $table->timestamp('forgot_password_token_expiry')->nullable();
            $table->string('force_password_change')->default('no');
            $table->string('notifications_system')->default('yes_email');
            $table->string('notifications_new_project')->default('no');
            $table->string('notifications_projects_activity')->default('yes_email');
            $table->string('notifications_billing_activity')->default('yes_email');
            $table->string('notifications_new_assignement')->default('yes_email');
            $table->string('notifications_leads_activity')->default('yes_email');
            $table->string('notifications_tasks_activity')->default('yes_email');
            $table->string('notifications_tickets_activity')->default('yes_email');
            $table->string('thridparty_stripe_customer_id')->nullable();
            $table->string('dashboard_access')->default('no');
            $table->string('welcome_email_sent')->default('no');
            $table->string('gender')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('notes')->nullable();
            $table->string('device_token')->nullable();
            $table->string('have_pt_session')->nullable();
            $table->string('avatar')->nullable();
            $table->string('membership_id')->nullable();
            $table->string('subscription_end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users_fetched_api');
    }
}
