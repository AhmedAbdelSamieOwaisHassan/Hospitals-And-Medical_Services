import "./bootstrap";

import Alpine from "alpinejs";
import { Livewire } from "../../vendor/livewire/livewire/dist/livewire.esm";
import Clipboard from "@ryangjchandler/alpine-clipboard";

Alpine.plugin(Clipboard);

Livewire.start();
window.Alpine = Alpine;

Alpine.start();
