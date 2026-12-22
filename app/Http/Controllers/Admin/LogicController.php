<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Settings;
use App\Models\User;
use Illuminate\Http\Request;

class LogicController extends Controller
{
    public function addagent(Request $request)
    {
        $request->validate([
            'user' => 'required|exists:users,id',
            'referred_users' => 'nullable|numeric|min:0',
        ]);

        $user = User::findOrFail($request->user);

        $agent = Agent::firstOrNew(['agent' => $user->id]);
        $agent->total_refered = $request->referred_users ?? $agent->total_refered ?? 0;
        $agent->save();

        $this->auditAdminAction('admin.agent.created', 'Added or updated an agent record.', $agent, [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'total_refered' => $agent->total_refered,
        ]);

        return redirect()->back()->with('success', 'Agent saved successfully!');
    }

    public function viewagent($agent)
    {
        return view('admin.viewagent', [
            'title' => 'Agent record',
            'agent' => User::where('id', $agent)->first(),
            'ag_r' => User::where('ref_by', $agent)->get(),
            'settings' => Settings::where('id', 1)->first(),
        ]);
    }

    public function delagent($id)
    {
        $agent = Agent::find($id);

        if (! $agent) {
            return redirect()->back()->with('message', 'Agent record not found.');
        }

        Agent::where('id', $id)->delete();

        $this->auditAdminAction('admin.agent.deleted', 'Deleted an agent record.', [
            'type' => Agent::class,
            'id' => $agent->id,
        ], [
            'agent_user_id' => $agent->agent,
            'total_refered' => $agent->total_refered,
        ]);

        return redirect()->back()->with('success', 'Agent removed successfully!');
    }
}
