<?php

namespace OpenAI\Enums\Webhooks;

enum WebhookEvent: string
{
    case AgentEnvironmentExpired = 'agent.environment.expired';
    case AgentEnvironmentFailed = 'agent.environment.failed';
    case AgentEnvironmentReady = 'agent.environment.ready';
    case AgentEnvironmentSuspended = 'agent.environment.suspended';
    case AgentFleetFinished = 'agent.fleet.finished';
    case AgentSessionActionRequired = 'agent.session.action_required';
    case AgentSessionAsyncActionRequested = 'agent.session.async_action_requested';
    case AgentSessionCreated = 'agent.session.created';
    case AgentSessionExpired = 'agent.session.expired';
    case AgentSessionFailed = 'agent.session.failed';
    case AgentSessionIdle = 'agent.session.idle';
    case AgentSessionInProgress = 'agent.session.in_progress';
    case BatchCancelled = 'batch.cancelled';
    case BatchCompleted = 'batch.completed';
    case BatchExpired = 'batch.expired';
    case BatchFailed = 'batch.failed';
    case EvalRunCancelled = 'eval.run.canceled';
    case EvalRunFailed = 'eval.run.failed';
    case EvalRunSucceeded = 'eval.run.succeeded';
    case FineTuningJobCancelled = 'fine_tuning.job.cancelled';
    case FineTuningJobFailed = 'fine_tuning.job.failed';
    case FineTuningJobSucceeded = 'fine_tuning.job.succeeded';
    case HealthAlertResolved = 'health.alert.resolved';
    case HealthAlertTriggered = 'health.alert.triggered';
    case LiveCallIncoming = 'live.call.incoming';
    case LiveTransportConnected = 'live.transport.connected';
    case LiveTransportIncoming = 'live.transport.incoming';
    case RealtimeCallIncoming = 'realtime.call.incoming';
    case ResponseCancelled = 'response.cancelled';
    case ResponseCompleted = 'response.completed';
    case ResponseFailed = 'response.failed';
    case ResponseIncomplete = 'response.incomplete';
    case SafetyAlertCreated = 'safety.alert.created';
    case SafetyDeactivationIssued = 'safety.deactivation_issued';
    case SafetyOrgAlertCreated = 'safety.org_alert.created';
    case SafetyWarningIssued = 'safety.warning_issued';
    case VideoCompleted = 'video.completed';
    case VideoFailed = 'video.failed';
}
