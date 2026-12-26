<script setup lang="ts">
import { IconDownload } from '@tabler/icons-vue';
import { onMounted } from 'vue';

import { Button } from '@/components/ui/button';
import { useInstallApp } from '@/composables/useInstallApp';

const { canInstall, refresh, install } = useInstallApp();

onMounted(refresh);
</script>

<template>
    <Button
        v-if="canInstall"
        type="button"
        variant="outline"
        size="sm"
        data-testid="install-app-button"
        @click="install"
    >
        <IconDownload />
        {{ $t('install_app.button') }}
    </Button>
</template>
