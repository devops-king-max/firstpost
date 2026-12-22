<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';

defineProps<{
    title: string;
    description: string;
    action: string;
    testId: string;
    cancelTestId: string;
    actionTestId: string;
}>();

const open = defineModel<boolean>('open', { required: true });

const emit = defineEmits<{ confirm: []; cancel: [] }>();

const onOpenChange = (value: boolean): void => {
    open.value = value;
    if (!value) emit('cancel');
};

const confirm = (): void => {
    emit('confirm');
};
</script>

<template>
    <AlertDialog :open="open" @update:open="onOpenChange">
        <AlertDialogContent :data-testid="testId">
            <AlertDialogHeader>
                <AlertDialogTitle>
                    {{ title }}
                </AlertDialogTitle>
                <AlertDialogDescription class="text-foreground">
                    {{ description }}
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel :data-testid="cancelTestId">
                    {{ $t('common.cancel') }}
                </AlertDialogCancel>
                <Button
                    variant="destructive"
                    size="lg"
                    :data-testid="actionTestId"
                    @click="confirm"
                >
                    {{ action }}
                </Button>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
