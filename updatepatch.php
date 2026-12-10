<?php
// Update extension, https://github.com/annaesvensson/yellow-update

class YellowUpdatePatch {
    const VERSION = "1.0.4";
    public $yellow;                 // access to API
    
    // Handle initialisation
    public function onLoad($yellow) {
        $this->yellow = $yellow;
    }
    
    // Handle update
    public function onUpdate($action) {
        if ($action=="patch") {
            $this->checkYellow09();
            $this->checkYellow10();
        }
    }

    // Check patches for Yellow 0.9
    public function checkYellow09() {
        $patch = false;
        if (is_file("system/extensions/core.php") && is_file("system/workers/core.php")) {
            $fileNameObsolete = "system/extensions/core.php";
            if (!$this->yellow->toolbox->deleteFile($fileNameObsolete, $this->yellow->system->get("coreTrashDirectory"))) {
                $this->yellow->toolbox->log("error", "Can't delete file '$fileNameObsolete'!");
            }
            $patch = true;
        }
        if (is_file("system/extensions/update.php") && is_file("system/workers/update.php")) {
            $pathSource = "system/extensions/";
            $pathDestination = "system/workers/";
            foreach ($this->yellow->toolbox->getDirectoryEntries($pathSource, "/^.*$/", true, false, false) as $entry) {
                if (!preg_match("/\.(php|js|css|gif|jpeg|jpg|png|svg|json|woff|woff2)$/", $entry)) continue;
                $fileNameSource = $pathSource.$entry;
                $fileNameDestination = $pathDestination.$entry;
                if (is_file($fileNameDestination)) {
                    if (!$this->yellow->toolbox->deleteFile($fileNameSource, $this->yellow->system->get("coreTrashDirectory"))) {
                        $this->yellow->toolbox->log("error", "Can't delete file '$fileNameSource'!");
                    }
                } else {
                    if (!$this->yellow->toolbox->renameFile($fileNameSource, $fileNameDestination)) {
                        $this->yellow->toolbox->log("error", "Can't write file '$fileNameDestination'!");
                    }
                }
            }
            $fileNameSource = $this->yellow->system->get("coreExtensionDirectory")."update-current.ini";
            $fileNameDestination = $this->yellow->system->get("coreExtensionDirectory")."yellow-update-installed.ini";
            if (is_file($fileNameSource) && !is_file($fileNameDestination) &&
                !$this->yellow->toolbox->renameFile($fileNameSource, $fileNameDestination)) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileNameDestination'!");
            }
            $fileData = $fileDataNew = $this->yellow->toolbox->readFile($fileNameDestination);
            $fileDataNew = str_replace("system/extensions/", "system/workers/", $fileDataNew);
            if ($fileData!=$fileDataNew && !$this->yellow->toolbox->writeFile($fileNameDestination, $fileDataNew)) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileNameDestination'!");
            }
            $fileNameObsolete = "system/workers/command.php";
            if ($this->yellow->extension->isExisting("update") && is_file($fileNameObsolete)) {
                if ($this->yellow->extension->get("update")->removeExtensionFile($fileNameObsolete)==200) {
                    $this->yellow->extension->get("update")->updateExtensionSettings("command", "uninstall");
                    $this->yellow->extension->get("update")->updateSystemSettings("command", "uninstall");
                    $this->yellow->extension->get("update")->updateLanguageSettings("command", "uninstall");
                } else {
                    $this->yellow->toolbox->log("error", "Can't delete file '$fileNameObsolete'!");
                }
            }
            $patch = true;
        }
        $fileName = $this->yellow->system->get("coreExtensionDirectory").$this->yellow->system->get("coreSystemFile");
        if ($this->yellow->system->get("updateInstalledFile")=="update-installed.ini") {
            $fileNameSource = $this->yellow->system->get("coreExtensionDirectory")."update-installed.ini";
            $fileNameDestination = $this->yellow->system->get("coreExtensionDirectory")."yellow-update-installed.ini";
            if (is_file($fileNameSource) && !is_file($fileNameDestination) &&
                !$this->yellow->toolbox->renameFile($fileNameSource, $fileNameDestination)) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileNameDestination'!");
            }
            if (!$this->yellow->system->save($fileName, array("updateInstalledFile" => "yellow-update-installed.ini"))) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileName'!");
            }
            $patch = true;
        }
        if ($this->yellow->system->get("updateAvailableFile")=="update-available.ini") {
            $fileNameSource = $this->yellow->system->get("coreExtensionDirectory")."update-available.ini";
            $fileNameDestination = $this->yellow->system->get("coreExtensionDirectory")."yellow-update-maintained.ini";
            if (is_file($fileNameSource) && !is_file($fileNameDestination) &&
                !$this->yellow->toolbox->renameFile($fileNameSource, $fileNameDestination)) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileNameDestination'!");
            }
            if (!$this->yellow->system->save($fileName, array("updateAvailableFile" => "yellow-update-maintained.ini"))) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileName'!");
            }
            $patch = true;
        }
        if ($this->yellow->system->isExisting("updateCurrentRelease")) {
            $updateInstalledRelease = $this->yellow->system->get("updateCurrentRelease");
            if (!$this->yellow->system->save($fileName, array("updateInstalledRelease" => $updateInstalledRelease))) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileName'!");
            }
            $patch = true;
        }
        if ($this->yellow->system->isExisting("editSiteEmail")) {
            $from = $this->yellow->system->get("editSiteEmail");
            if (!$this->yellow->system->save($fileName, array("from" => $from))) {
                $this->yellow->toolbox->log("error", "Can't write file '$fileName'!");
            }
            $patch = true;
        }
        if ($patch) $this->yellow->toolbox->log("info", "Apply patches for Yellow 0.9");
    }
    
    // Check patches for Yellow 1.0
    public function checkYellow10() {
        $patch = false;
        if ($patch) $this->yellow->toolbox->log("info", "Apply patches for Yellow 1.0");
    }
}
