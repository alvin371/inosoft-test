import { setupServer } from 'msw/node'
import { masterHandlers } from './handlers/master.handlers'
import { inspectionHandlers } from './handlers/inspection.handlers'

export const server = setupServer(...masterHandlers, ...inspectionHandlers)
