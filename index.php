<?php

echo view(app('sage.view'), app('sage.data'))->render(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sage entry point; Blade escapes inside the views.
