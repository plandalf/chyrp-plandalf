<?php
use plandalf\checkout\markup as Markup;
require_once __DIR__ . '/Markup.php';

class Plandalf extends Modules {
    private bool $used = false;
    private bool $loaded = false;

    public static function __install(): void {
        Config::current()->set("module_plandalf", [
            "host" => "admin.plandalf.dev", "mode" => "live", "every" => false
        ], true);
    }

    public static function __uninstall($confirm): void {
        if ($confirm)
            Config::current()->remove("module_plandalf");
    }

    public function settings_nav($navs): array {
        if (Visitor::current()->group->can("change_settings"))
            $navs["plandalf_settings"] = ["title" => "Plandalf"];
        return $navs;
    }

    public function admin_plandalf_settings($admin): void {
        if (!Visitor::current()->group->can("change_settings"))
            show_403(__("Access Denied"), __("You do not have sufficient privileges to change settings."));
        if (empty($_POST)) {
            $admin->display("pages".DIR."plandalf_settings");
            return;
        }
        if (!isset($_POST["hash"]) || !Session::check_token($_POST["hash"]))
            show_403(__("Access Denied"), __("Invalid authentication token."));
        $host = $_POST["host"] ?? "";
        $mode = $_POST["mode"] ?? "";
        if (!is_string($host) || !Markup::host($host) || !in_array($mode, ["live","test"], true))
            error("Plandalf", "Enter a Plandalf host and select Live or Test.", code:400);
        Config::current()->set("module_plandalf", [
            "host" => $host, "mode" => $mode, "every" => isset($_POST["every"])
        ]);
        Flash::notice(__("Settings updated."), "plandalf_settings");
    }

    public function markup_post_text($text, $post = null): string {
        return $this->elements($text);
    }

    public function markup_page_text($text, $page = null): string {
        return $this->elements($text);
    }

    private function elements($text): string {
        $config = Config::current()->module_plandalf;
        return preg_replace_callback('~<!--\s*plandalf\s+(.*?)\s*-->~s', function ($match) use ($config) {
            $args = json_decode($match[1], true);
            $kind = $args["type"] ?? "";
            if (!Markup::host($config["host"]) || !in_array($kind, ["checkout","embed","timer"], true))
                return "";
            $html = Markup::render($kind, $args, $config["mode"]);
            if ($html !== "")
                $this->used = true;
            return $html;
        }, $text);
    }

    public function end_content(): string {
        $config = Config::current()->module_plandalf;
        $host = $config["host"];
        // Sidebar navigation may format pages that are never displayed.
        $visible = $this->used && preg_match('/data-plandalf-(?:present|mount|promo)=/', (string) ob_get_contents());
        if ($this->loaded || (!$visible && !$config["every"]) || !Markup::host($host))
            return "";
        $this->loaded = true;
        // Extend only the bundled policy. Leave custom policies to their owners.
        if (in_array("content_security_policy", Config::current()->enabled_modules, true)) {
            $hash = base64_encode(hash("sha256", error_style(), true));
            $base = "Content-Security-Policy: default-src 'self'; style-src 'self' 'sha256-$hash'; script-src 'self'; frame-src 'self' https:; frame-ancestors 'self'; form-action 'self';";
            if (in_array($base, headers_list(), true)) {
                $policy = Markup::policy($host);
                unset($policy["frame-src"]); // The default already permits HTTPS frames.
                $policy["style-src-attr"] = ["'unsafe-inline'"];
                foreach ($policy as $directive => $sources)
                    $base .= " $directive 'self' ".implode(" ", $sources).";";
                header($base);
            }
        }
        return '<script async src="https://'.$host.'/js/plandalf-sdk.js"></script>';
    }
}
