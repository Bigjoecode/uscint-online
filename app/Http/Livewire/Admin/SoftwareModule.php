<?php

namespace App\Http\Livewire\Admin;

use App\Models\Settings;
use App\Traits\PingServer;
use Livewire\Component;

class SoftwareModule extends Component
{
    use PingServer;

    public function render()
    {
        return view('livewire.admin.software-module');
    }

    public function updateModule($module, $value)
    {
        $settings = Settings::find(1);

        if ($module == 'membership' or $module == 'signal') {

            $response = $this->fetctApi('/set-modules', [
                'value' => $value,
                'module' => $module
            ], 'POST');
            $info = (object) $response->json();

            if ($response->failed() or data_get($info, 'error')) {
                return redirect()->route('appsettingshow')->with('message', data_get($info, 'message', 'Remote service is unavailable.'));
            }
            if (!data_get($info, 'error') or $response->successful()) {
                $options = $settings->modules;
                $options[$module] = $value == 'true' ? true : false;
                $settings->modules = $options;
                $settings->save();
                return redirect()->route('appsettingshow')->with('success', data_get($info, 'message', 'Action Successful'));
            }
        } else {
            //save option
            $options = $settings->modules;
            $options[$module] = $value == 'true' ? true : false;
            $settings->modules = $options;
            $settings->save();
            return redirect()->route('appsettingshow')->with('success', 'Action Successful');
        }
    }
}
